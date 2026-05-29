<?php
class Auth {

    public static function getToken(): ?string {
        $headers = getallheaders();
        $auth = $headers['Authorization'] ?? $headers['authorization'] ?? '';
        if (preg_match('/Bearer\s+(.+)/', $auth, $m)) {
            return $m[1];
        }
        return null;
    }

    public static function requireAuth(): array {
        $token = self::getToken();
        if (!$token) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Token manquant.']);
            exit;
        }

        $pdo = getDB();
        $stmt = $pdo->prepare("
            SELECT u.id_utilisateur, u.nom, u.prenom, r.libelle_role
            FROM tokens t
            JOIN utilisateur u ON u.id_utilisateur = t.id_utilisateur
            JOIN role r ON r.id_role = u.id_role
            WHERE t.token = ? AND t.expires_at > NOW()
        ");
        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Token invalide ou expiré.']);
            exit;
        }

        return $user;
    }

    public static function requireAdmin(): array {
        $user = self::requireAuth();
        if ($user['libelle_role'] !== 'Administrateur') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Accès refusé.']);
            exit;
        }
        return $user;
    }

    public static function getAuthUser(): array {
        return self::requireAuth();
    }
}