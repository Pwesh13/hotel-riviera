<?php

// ============================================================
// controllers/ReservationController.php
// CRUD des réservations + vérification de disponibilité
// ============================================================

class ReservationController {

    // GET /reservations — liste toutes les réservations
    // Filtres optionnels : ?etat=confirmee  |  ?id_chambre=5  |  ?id_client=3
    public static function index(): void {
        $pdo    = getDB();
        $where  = [];
        $params = [];

        if (!empty($_GET['etat'])) {
            $where[]  = 'r.etat = ?';
            $params[] = $_GET['etat'];
        }
        if (!empty($_GET['id_chambre'])) {
            $where[]  = 'r.id_chambre = ?';
            $params[] = (int)$_GET['id_chambre'];
        }
        if (!empty($_GET['id_client'])) {
            $where[]  = 'r.id_client = ?';
            $params[] = (int)$_GET['id_client'];
        }

        $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $stmt = $pdo->prepare("
            SELECT r.id_reservation, r.date_debut, r.date_fin, r.nb_nuits,
                   r.etat, r.prix_total, r.commentaire, r.date_creation,
                   c.id_chambre, c.numero AS numero_chambre,
                   t.nom_type, t.prix_base,
                   cl.id_client, cl.nom AS client_nom, cl.prenom AS client_prenom, cl.email,
                   u.nom AS agent_nom, u.prenom AS agent_prenom
            FROM reservation r
            JOIN chambre c       ON r.id_chambre     = c.id_chambre
            JOIN type_chambre t  ON c.id_type         = t.id_type
            JOIN client cl       ON r.id_client       = cl.id_client
            JOIN utilisateur u   ON r.id_utilisateur  = u.id_utilisateur
            $whereSQL
            ORDER BY r.date_debut DESC
        ");
        $stmt->execute($params);

        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    }

    // GET /reservations/{id}
    public static function show(int $id): void {
        $pdo  = getDB();
        $stmt = $pdo->prepare("
            SELECT r.id_reservation, r.date_debut, r.date_fin, r.nb_nuits,
                   r.etat, r.prix_total, r.commentaire, r.date_creation,
                   c.id_chambre, c.numero AS numero_chambre,
                   t.nom_type, t.prix_base,
                   cl.id_client, cl.nom AS client_nom, cl.prenom AS client_prenom,
                   cl.email, cl.telephone,
                   u.nom AS agent_nom, u.prenom AS agent_prenom
            FROM reservation r
            JOIN chambre c       ON r.id_chambre     = c.id_chambre
            JOIN type_chambre t  ON c.id_type         = t.id_type
            JOIN client cl       ON r.id_client       = cl.id_client
            JOIN utilisateur u   ON r.id_utilisateur  = u.id_utilisateur
            WHERE r.id_reservation = ?
        ");
        $stmt->execute([$id]);
        $reservation = $stmt->fetch();

        if (!$reservation) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Réservation introuvable.']);
            return;
        }

        echo json_encode(['success' => true, 'data' => $reservation]);
    }

    // POST /reservations — créer une réservation
    // Body : { "id_client": 1, "id_chambre": 5, "date_debut": "2026-06-01", "date_fin": "2026-06-05", "commentaire": "..." }
    public static function store(array $body): void {
        $pdo    = getDB();
        $errors = self::validate($body);

        if ($errors) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
            return;
        }

        // Vérification de disponibilité — requête clé du projet
        if (!self::estDisponible($pdo, (int)$body['id_chambre'], $body['date_debut'], $body['date_fin'])) {
            http_response_code(409);
            echo json_encode([
                'success' => false,
                'message' => 'Cette chambre n\'est pas disponible pour les dates sélectionnées.'
            ]);
            return;
        }

        // Calcul du prix total : nb_nuits × prix_base du type de chambre
        $stmtPrix = $pdo->prepare("
            SELECT t.prix_base,
                   DATEDIFF(?, ?) AS nb_nuits
            FROM chambre c
            JOIN type_chambre t ON c.id_type = t.id_type
            WHERE c.id_chambre = ?
        ");
        $stmtPrix->execute([$body['date_fin'], $body['date_debut'], (int)$body['id_chambre']]);
        $prix = $stmtPrix->fetch();

        $prix_total = $prix['prix_base'] * $prix['nb_nuits'];

        // Insertion
        $stmt = $pdo->prepare("
            INSERT INTO reservation (date_debut, date_fin, etat, prix_total, commentaire, id_client, id_utilisateur, id_chambre)
            VALUES (?, ?, 'en_attente', ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $body['date_debut'],
            $body['date_fin'],
            $prix_total,
            $body['commentaire']   ?? null,
            (int)$body['id_client'],
            $_SESSION['id_utilisateur'],   // l'agent connecté qui crée la réservation
            (int)$body['id_chambre'],
        ]);

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Réservation créée avec succès.',
            'data'    => [
                'id_reservation' => (int)$pdo->lastInsertId(),
                'prix_total'     => $prix_total,
                'nb_nuits'       => (int)$prix['nb_nuits'],
            ]
        ]);
    }

    // PUT /reservations/{id} — modifier l'état ou le commentaire
    // Body : { "etat": "confirmee" }  |  { "etat": "annulee" }  |  { "commentaire": "..." }
    public static function update(int $id, array $body): void {
        $pdo = getDB();

        // Vérifier que la réservation existe
        $stmtCheck = $pdo->prepare("SELECT id_reservation, etat FROM reservation WHERE id_reservation = ?");
        $stmtCheck->execute([$id]);
        $reservation = $stmtCheck->fetch();

        if (!$reservation) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Réservation introuvable.']);
            return;
        }

        // On ne peut pas modifier une réservation déjà terminée ou annulée
        if (in_array($reservation['etat'], ['terminee', 'annulee'])) {
            http_response_code(409);
            echo json_encode([
                'success' => false,
                'message' => 'Impossible de modifier une réservation ' . $reservation['etat'] . '.'
            ]);
            return;
        }

        $fields = [];
        $params = [];

        if (!empty($body['etat'])) {
            $etatsValides = ['en_attente', 'confirmee', 'annulee', 'terminee'];
            if (!in_array($body['etat'], $etatsValides)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'État invalide.']);
                return;
            }
            $fields[] = 'etat = ?';
            $params[] = $body['etat'];
        }

        if (isset($body['commentaire'])) {
            $fields[] = 'commentaire = ?';
            $params[] = $body['commentaire'];
        }

        if (empty($fields)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Aucune donnée à mettre à jour.']);
            return;
        }

        $params[] = $id;
        $pdo->prepare("UPDATE reservation SET " . implode(', ', $fields) . " WHERE id_reservation = ?")
            ->execute($params);

        echo json_encode(['success' => true, 'message' => 'Réservation mise à jour.']);
    }

    // DELETE /reservations/{id} — annuler une réservation (= passe l'état à "annulee")
    public static function destroy(int $id): void {
        $pdo  = getDB();
        $stmt = $pdo->prepare("
            UPDATE reservation SET etat = 'annulee'
            WHERE id_reservation = ? AND etat NOT IN ('terminee', 'annulee')
        ");
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Réservation introuvable ou déjà annulée/terminée.']);
            return;
        }

        echo json_encode(['success' => true, 'message' => 'Réservation annulée.']);
    }

    // ---- Méthodes privées ----

    // Vérifie qu'aucune réservation active ne chevauche la période demandée
    private static function estDisponible(PDO $pdo, int $id_chambre, string $debut, string $fin, ?int $exclude_id = null): bool {
        $sql = "
            SELECT COUNT(*) FROM reservation
            WHERE id_chambre = ?
              AND etat NOT IN ('annulee', 'terminee')
              AND date_debut < ?
              AND date_fin   > ?
        ";
        $params = [$id_chambre, $fin, $debut];

        // Si on modifie une réservation existante, on l'exclut de la vérification
        if ($exclude_id !== null) {
            $sql     .= " AND id_reservation != ?";
            $params[] = $exclude_id;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() === 0;
    }

    private static function validate(array $body): array {
        $errors = [];
        if (empty($body['id_client']))  $errors[] = 'Le client est obligatoire.';
        if (empty($body['id_chambre'])) $errors[] = 'La chambre est obligatoire.';
        if (empty($body['date_debut'])) $errors[] = 'La date de début est obligatoire.';
        if (empty($body['date_fin']))   $errors[] = 'La date de fin est obligatoire.';

        if (!empty($body['date_debut']) && !empty($body['date_fin'])) {
            if ($body['date_debut'] >= $body['date_fin']) {
                $errors[] = 'La date de fin doit être après la date de début.';
            }
            if ($body['date_debut'] < date('Y-m-d')) {
                $errors[] = 'La date de début ne peut pas être dans le passé.';
            }
        }

        return $errors;
    }
}