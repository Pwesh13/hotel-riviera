<?php

// ============================================================
// controllers/ChambreController.php
// CRUD des chambres + équipements associés
// ============================================================

class ChambreController {

    // GET /chambres — liste toutes les chambres avec leur type et équipements
    public static function index(): void {
        $pdo = getDB();

        // Paramètres de filtre optionnels dans l'URL
        $statut  = $_GET['statut']   ?? null;  // ?statut=disponible
        $id_type = $_GET['id_type']  ?? null;  // ?id_type=2

        $where  = [];
        $params = [];

        if ($statut) {
            $where[]  = 'c.statut = ?';
            $params[] = $statut;
        }
        if ($id_type) {
            $where[]  = 'c.id_type = ?';
            $params[] = (int)$id_type;
        }

        $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $stmt = $pdo->prepare("
            SELECT c.id_chambre, c.numero, c.etage, c.statut, c.description,
                   t.id_type, t.nom_type, t.capacite, t.prix_base
            FROM chambre c
            JOIN type_chambre t ON c.id_type = t.id_type
            $whereSQL
            ORDER BY c.numero ASC
        ");
        $stmt->execute($params);
        $chambres = $stmt->fetchAll();

        // Pour chaque chambre, on récupère ses équipements
        $stmtEq = $pdo->prepare("
            SELECT e.id_equipement, e.nom_equipement
            FROM equipement e
            JOIN chambre_equipement ce ON e.id_equipement = ce.id_equipement
            WHERE ce.id_chambre = ?
        ");

        foreach ($chambres as &$chambre) {
            $stmtEq->execute([$chambre['id_chambre']]);
            $chambre['equipements'] = $stmtEq->fetchAll();
        }

        echo json_encode([
            'success' => true,
            'data'    => $chambres
        ]);
    }

    // GET /chambres/{id} — détail d'une chambre
    public static function show(int $id): void {
        $pdo  = getDB();
        $stmt = $pdo->prepare("
            SELECT c.id_chambre, c.numero, c.etage, c.statut, c.description,
                   t.id_type, t.nom_type, t.capacite, t.prix_base
            FROM chambre c
            JOIN type_chambre t ON c.id_type = t.id_type
            WHERE c.id_chambre = ?
        ");
        $stmt->execute([$id]);
        $chambre = $stmt->fetch();

        if (!$chambre) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Chambre introuvable.']);
            return;
        }

        // Équipements de la chambre
        $stmtEq = $pdo->prepare("
            SELECT e.id_equipement, e.nom_equipement
            FROM equipement e
            JOIN chambre_equipement ce ON e.id_equipement = ce.id_equipement
            WHERE ce.id_chambre = ?
        ");
        $stmtEq->execute([$id]);
        $chambre['equipements'] = $stmtEq->fetchAll();

        echo json_encode(['success' => true, 'data' => $chambre]);
    }

    // POST /chambres — créer une chambre (admin uniquement)
    // Body : { "numero": 701, "etage": 7, "id_type": 1, "description": "...", "equipements": [1,2,3] }
    public static function store(array $body): void {
        $pdo = getDB();

        // Validation
        $errors = self::validate($body);
        if ($errors) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
            return;
        }

        // Vérifier que le numéro n'existe pas déjà
        $stmtCheck = $pdo->prepare("SELECT id_chambre FROM chambre WHERE numero = ?");
        $stmtCheck->execute([$body['numero']]);
        if ($stmtCheck->fetch()) {
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => 'Ce numéro de chambre existe déjà.']);
            return;
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("
                INSERT INTO chambre (numero, etage, statut, description, id_type)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                (int)$body['numero'],
                isset($body['etage']) ? (int)$body['etage'] : null,
                $body['statut']      ?? 'disponible',
                $body['description'] ?? null,
                (int)$body['id_type'],
            ]);

            $id_chambre = (int)$pdo->lastInsertId();

            // Insertion des équipements si fournis
            if (!empty($body['equipements']) && is_array($body['equipements'])) {
                self::insertEquipements($pdo, $id_chambre, $body['equipements']);
            }

            $pdo->commit();

            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Chambre créée avec succès.',
                'data'    => ['id_chambre' => $id_chambre]
            ]);

        } catch (Exception $e) {
            $pdo->rollBack();
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la création.']);
        }
    }

    // PUT /chambres/{id} — modifier une chambre (admin uniquement)
    public static function update(int $id, array $body): void {
        $pdo = getDB();

        // Vérifier que la chambre existe
        $stmtCheck = $pdo->prepare("SELECT id_chambre FROM chambre WHERE id_chambre = ?");
        $stmtCheck->execute([$id]);
        if (!$stmtCheck->fetch()) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Chambre introuvable.']);
            return;
        }

        $pdo->beginTransaction();
        try {
            // On construit dynamiquement les champs à mettre à jour
            $fields = [];
            $params = [];

            if (isset($body['statut']))      { $fields[] = 'statut = ?';      $params[] = $body['statut']; }
            if (isset($body['description'])) { $fields[] = 'description = ?'; $params[] = $body['description']; }
            if (isset($body['etage']))       { $fields[] = 'etage = ?';       $params[] = (int)$body['etage']; }
            if (isset($body['id_type']))     { $fields[] = 'id_type = ?';     $params[] = (int)$body['id_type']; }

            if ($fields) {
                $params[] = $id;
                $pdo->prepare("UPDATE chambre SET " . implode(', ', $fields) . " WHERE id_chambre = ?")
                    ->execute($params);
            }

            // Mise à jour des équipements si fournis (on remplace tout)
            if (isset($body['equipements']) && is_array($body['equipements'])) {
                $pdo->prepare("DELETE FROM chambre_equipement WHERE id_chambre = ?")->execute([$id]);
                if (!empty($body['equipements'])) {
                    self::insertEquipements($pdo, $id, $body['equipements']);
                }
            }

            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Chambre mise à jour.']);

        } catch (Exception $e) {
            $pdo->rollBack();
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour.']);
        }
    }

    // DELETE /chambres/{id} — supprimer une chambre (admin uniquement)
    public static function destroy(int $id): void {
        $pdo = getDB();

        // Vérifier qu'aucune réservation active n'est liée à cette chambre
        $stmtCheck = $pdo->prepare("
            SELECT id_reservation FROM reservation
            WHERE id_chambre = ? AND etat IN ('en_attente', 'confirmee')
        ");
        $stmtCheck->execute([$id]);
        if ($stmtCheck->fetch()) {
            http_response_code(409);
            echo json_encode([
                'success' => false,
                'message' => 'Impossible de supprimer : des réservations actives existent pour cette chambre.'
            ]);
            return;
        }

        $stmt = $pdo->prepare("DELETE FROM chambre WHERE id_chambre = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Chambre introuvable.']);
            return;
        }

        echo json_encode(['success' => true, 'message' => 'Chambre supprimée.']);
    }

    // ---- Méthodes privées ----

    private static function validate(array $body): array {
        $errors = [];
        if (empty($body['numero']))  $errors[] = 'Le numéro de chambre est obligatoire.';
        if (empty($body['id_type'])) $errors[] = 'Le type de chambre est obligatoire.';
        return $errors;
    }

    private static function insertEquipements(PDO $pdo, int $id_chambre, array $equipements): void {
        $stmt = $pdo->prepare("INSERT INTO chambre_equipement (id_chambre, id_equipement) VALUES (?, ?)");
        foreach ($equipements as $id_eq) {
            $stmt->execute([$id_chambre, (int)$id_eq]);
        }
    }
}