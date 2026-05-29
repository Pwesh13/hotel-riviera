<?php

// ============================================================
// config/database.php
// Connexion PDO à la base de données hotelriviera
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'hotelriviera');
define('DB_USER', 'root');       // à adapter selon ton environnement
define('DB_PASS', '');           // à adapter selon ton environnement
define('DB_CHARSET', 'utf8mb4');

function getDB(): PDO {
    static $pdo = null;

    // On réutilise la même connexion si elle existe déjà (singleton)
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // lance une exception en cas d'erreur SQL
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // retourne des tableaux associatifs
            PDO::ATTR_EMULATE_PREPARES   => false,                     // requêtes préparées natives (sécurité)
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // On n'affiche jamais le message brut en prod — ici on renvoie du JSON propre
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Erreur de connexion à la base de données.'
            ]);
            exit;
        }
    }

    return $pdo;
}