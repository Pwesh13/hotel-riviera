<?php

// ============================================================
// controllers/AuthController.php
// Gère la connexion et déconnexion
// ============================================================

class AuthController {

    // POST /auth/login
    // Body attendu : { "login": "...", "mdp": "..." }
    public static function login(array $body): void {
        $login = trim($body['login'] ?? '');
        $mdp   = $body['mdp'] ?? '';

        // Validation basique
        if (empty($login) || empty($mdp)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Login et mot de passe obligatoires.'
            ]);
            return;
        }

        $pdo = getDB();

        // On récupère l'utilisateur avec son rôle
        $stmt = $pdo->prepare("
            SELECT u.id_utilisateur, u.nom, u.prenom, u.login, u.mdp, u.actif,
                   r.libelle_role
            FROM utilisateur u
            JOIN role r ON u.id_role = r.id_role
            WHERE u.login = ?
        ");
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        // Utilisateur introuvable
        if (!$user) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Identifiants incorrects.'
            ]);
            return;
        }

        // Compte désactivé
        if (!$user['actif']) {
            http_response_code(403);
            echo json_encode([
                'success' => false,
                'message' => 'Ce compte est désactivé.'
            ]);
            return;
        }

        // Vérification du mot de passe (hashé avec password_hash en BDD)
        if (!password_verify($mdp, $user['mdp'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Identifiants incorrects.'
            ]);
            return;
        }

        // Connexion OK — on stocke les infos en session
        $_SESSION['id_utilisateur'] = $user['id_utilisateur'];
        $_SESSION['nom']            = $user['nom'];
        $_SESSION['prenom']         = $user['prenom'];
        $_SESSION['role']           = $user['libelle_role'];

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Connexion réussie.',
            'data'    => [
                'id_utilisateur' => $user['id_utilisateur'],
                'nom'            => $user['nom'],
                'prenom'         => $user['prenom'],
                'role'           => $user['libelle_role'],
            ]
        ]);
    }

    // POST /auth/logout
    public static function logout(): void {
        session_destroy();

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Déconnexion réussie.'
        ]);
    }

    // GET /auth/me — renvoie l'utilisateur connecté (utilisé par React au démarrage)
    public static function me(): void {
        if (!isset($_SESSION['id_utilisateur'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Non connecté.'
            ]);
            return;
        }

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'data'    => Auth::getAuthUser()
        ]);
    }
}