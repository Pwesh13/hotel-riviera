<?php

// ============================================================
// controllers/ClientController.php
// CRUD des clients + historique des séjours
// ============================================================

class ClientController {

    // GET /clients — liste tous les clients
    // Filtre optionnel : ?search=dupont  (recherche sur nom, prenom, email)
    public static function index(): void {
        $pdo    = getDB();
        $search = $_GET['search'] ?? null;

        if ($search) {
            $like = '%' . $search . '%';
            $stmt = $pdo->prepare("
                SELECT id_client, nom, prenom, email, telephone, adresse, date_creation
                FROM client
                WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ?
                ORDER BY nom ASC, prenom ASC
            ");
            $stmt->execute([$like, $like, $like]);
        } else {
            $stmt = $pdo->query("
                SELECT id_client, nom, prenom, email, telephone, adresse, date_creation
                FROM client
                ORDER BY nom ASC, prenom ASC
            ");
        }

        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    }

    // GET /clients/{id} — fiche client + historique des réservations
    public static function show(int $id): void {
        $pdo  = getDB();
        $stmt = $pdo->prepare("
            SELECT id_client, nom, prenom, email, telephone, adresse, date_creation
            FROM client
            WHERE id_client = ?
        ");
        $stmt->execute([$id]);
        $client = $stmt->fetch();

        if (!$client) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Client introuvable.']);
            return;
        }

        // Historique des séjours du client
        $stmtR = $pdo->prepare("
            SELECT r.id_reservation, r.date_debut, r.date_fin, r.nb_nuits,
                   r.etat, r.prix_total, r.commentaire, r.date_creation,
                   c.numero AS numero_chambre, t.nom_type
            FROM reservation r
            JOIN chambre c ON r.id_chambre = c.id_chambre
            JOIN type_chambre t ON c.id_type = t.id_type
            WHERE r.id_client = ?
            ORDER BY r.date_debut DESC
        ");
        $stmtR->execute([$id]);
        $client['reservations'] = $stmtR->fetchAll();

        echo json_encode(['success' => true, 'data' => $client]);
    }

    // POST /clients — créer un client
    // Body : { "nom": "...", "prenom": "...", "email": "...", "telephone": "...", "adresse": "..." }
    public static function store(array $body): void {
        $pdo    = getDB();
        $errors = self::validate($body);

        if ($errors) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
            return;
        }

        // Vérifier que l'email n'est pas déjà utilisé
        $stmtCheck = $pdo->prepare("SELECT id_client FROM client WHERE email = ?");
        $stmtCheck->execute([trim($body['email'])]);
        if ($stmtCheck->fetch()) {
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => 'Un client avec cet email existe déjà.']);
            return;
        }

        $stmt = $pdo->prepare("
            INSERT INTO client (nom, prenom, email, telephone, adresse)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            trim($body['nom']),
            trim($body['prenom']),
            trim($body['email']),
            $body['telephone'] ?? null,
            $body['adresse']   ?? null,
        ]);

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Client créé avec succès.',
            'data'    => ['id_client' => (int)$pdo->lastInsertId()]
        ]);
    }

    // PUT /clients/{id} — modifier un client
    public static function update(int $id, array $body): void {
        $pdo = getDB();

        $stmtCheck = $pdo->prepare("SELECT id_client FROM client WHERE id_client = ?");
        $stmtCheck->execute([$id]);
        if (!$stmtCheck->fetch()) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Client introuvable.']);
            return;
        }

        // Si l'email change, vérifier qu'il n'est pas déjà pris par quelqu'un d'autre
        if (!empty($body['email'])) {
            $stmtEmail = $pdo->prepare("SELECT id_client FROM client WHERE email = ? AND id_client != ?");
            $stmtEmail->execute([trim($body['email']), $id]);
            if ($stmtEmail->fetch()) {
                http_response_code(409);
                echo json_encode(['success' => false, 'message' => 'Cet email est déjà utilisé.']);
                return;
            }
        }

        $fields = [];
        $params = [];

        if (!empty($body['nom']))       { $fields[] = 'nom = ?';       $params[] = trim($body['nom']); }
        if (!empty($body['prenom']))    { $fields[] = 'prenom = ?';    $params[] = trim($body['prenom']); }
        if (!empty($body['email']))     { $fields[] = 'email = ?';     $params[] = trim($body['email']); }
        if (isset($body['telephone']))  { $fields[] = 'telephone = ?'; $params[] = $body['telephone']; }
        if (isset($body['adresse']))    { $fields[] = 'adresse = ?';   $params[] = $body['adresse']; }

        if (empty($fields)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Aucune donnée à mettre à jour.']);
            return;
        }

        $params[] = $id;
        $pdo->prepare("UPDATE client SET " . implode(', ', $fields) . " WHERE id_client = ?")
            ->execute($params);

        echo json_encode(['success' => true, 'message' => 'Client mis à jour.']);
    }

    // DELETE /clients/{id} — supprimer un client (admin uniquement)
    public static function destroy(int $id): void {
        $pdo = getDB();

        // Vérifier qu'aucune réservation n'est liée à ce client
        $stmtCheck = $pdo->prepare("SELECT id_reservation FROM reservation WHERE id_client = ? LIMIT 1");
        $stmtCheck->execute([$id]);
        if ($stmtCheck->fetch()) {
            http_response_code(409);
            echo json_encode([
                'success' => false,
                'message' => 'Impossible de supprimer : ce client a des réservations.'
            ]);
            return;
        }

        $stmt = $pdo->prepare("DELETE FROM client WHERE id_client = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Client introuvable.']);
            return;
        }

        echo json_encode(['success' => true, 'message' => 'Client supprimé.']);
    }

    // ---- Méthodes privées ----

    private static function validate(array $body): array {
        $errors = [];
        if (empty($body['nom']))    $errors[] = 'Le nom est obligatoire.';
        if (empty($body['prenom'])) $errors[] = 'Le prénom est obligatoire.';
        if (empty($body['email']))  $errors[] = "L'email est obligatoire.";
        elseif (!filter_var($body['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "L'email n'est pas valide.";
        }
        return $errors;
    }
}