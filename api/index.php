<?php

// ============================================================
// index.php
// Point d'entrée unique (front controller)
// Toutes les requêtes passent ici
// ============================================================

// Démarrage de la session PHP
session_start();

// Headers CORS + JSON (nécessaires pour React en dev)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost:5173');  // port Vite par défaut
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');             // obligatoire pour que les cookies de session passent

// Les requêtes OPTIONS sont envoyées par le navigateur avant chaque requête cross-origin
// On répond juste 200 et on s'arrête
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Chargement de la connexion BDD
require_once __DIR__ . '/config/database.php';

// Chargement du router
require_once __DIR__ . '/routes/router.php';