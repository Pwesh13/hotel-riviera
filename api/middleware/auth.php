<?php

// ============================================================
// middlewares/auth.php
// Vérifie qu'un utilisateur est bien connecté
// À appeler en haut de chaque route protégée
// ============================================================

class Auth {

    public static function requireAuth(): void {
        if (!isset($_SESSION['id_utilisateur'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Non autorisé. Veuillez vous connecter.'
            ]);
            exit;
        }
    }

    public static function requireAdmin(): void {
        self::requireAuth(); // d'abord vérifier qu'il est connecté

        if ($_SESSION['role'] !== 'Administrateur') {
            http_response_code(403);
            echo json_encode([
                'success' => false,
                'message' => 'Accès refusé. Droits administrateur requis.'
            ]);
            exit;
        }
    }

    // Retourne les infos de l'utilisateur connecté depuis la session
    public static function getAuthUser(): array {
        return [
            'id_utilisateur' => $_SESSION['id_utilisateur'],
            'nom'            => $_SESSION['nom'],
            'prenom'         => $_SESSION['prenom'],
            'role'           => $_SESSION['role'],
        ];
    }
}