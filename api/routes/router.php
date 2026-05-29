<?php

// ============================================================
// routes/router.php
// Dispatch les requêtes vers le bon controller
// selon la méthode HTTP et l'URL
// ============================================================

require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/ChambreController.php';
require_once __DIR__ . '/../controllers/ClientController.php';
require_once __DIR__ . '/../controllers/ReservationController.php';
require_once __DIR__ . '/../controllers/DashboardController.php';

// Récupération de la méthode HTTP et de l'URL
$method = $_SERVER['REQUEST_METHOD'];

// On nettoie l'URL : on retire le préfixe /hotelriviera si besoin
// et on sépare le chemin en segments
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace('/AP-HOTEL/api', '', $uri);
$segments = explode('/', trim($uri, '/'));

// $segments[0] = ressource (ex: "chambres")
// $segments[1] = id éventuel (ex: "5")
$resource = $segments[0] ?? '';
$id       = isset($segments[1]) && is_numeric($segments[1]) ? (int)$segments[1] : null;

// Corps de la requête JSON (pour POST et PUT)
$body = json_decode(file_get_contents('php://input'), true) ?? [];

// ============================================================
// DISPATCH
// ============================================================

switch ($resource) {

    // --- AUTH ---
    case 'auth':
        $action = $segments[1] ?? '';
        if ($method === 'POST' && $action === 'login') {
            AuthController::login($body);
        } elseif ($method === 'POST' && $action === 'logout') {
            AuthController::logout();
        } elseif ($method === 'GET' && $action === 'me') {
            AuthController::me();
        } else {
            respond404();
        }
        break;

    // --- CHAMBRES ---
    case 'chambres':
        Auth::requireAuth();
        if ($method === 'GET' && $id === null)        ChambreController::index();
        elseif ($method === 'GET' && $id !== null)    ChambreController::show($id);
        elseif ($method === 'POST')                   { Auth::requireAdmin(); ChambreController::store($body); }
        elseif ($method === 'PUT' && $id !== null)    { Auth::requireAdmin(); ChambreController::update($id, $body); }
        elseif ($method === 'DELETE' && $id !== null) { Auth::requireAdmin(); ChambreController::destroy($id); }
        else respond404();
        break;

    // --- CLIENTS ---
    case 'clients':
        Auth::requireAuth();
        if ($method === 'GET' && $id === null)        ClientController::index();
        elseif ($method === 'GET' && $id !== null)    ClientController::show($id);
        elseif ($method === 'POST')                   ClientController::store($body);
        elseif ($method === 'PUT' && $id !== null)    ClientController::update($id, $body);
        elseif ($method === 'DELETE' && $id !== null) { Auth::requireAdmin(); ClientController::destroy($id); }
        else respond404();
        break;

    // --- RÉSERVATIONS ---
    case 'reservations':
        Auth::requireAuth();
        if ($method === 'GET' && $id === null)        ReservationController::index();
        elseif ($method === 'GET' && $id !== null)    ReservationController::show($id);
        elseif ($method === 'POST')                   ReservationController::store($body);
        elseif ($method === 'PUT' && $id !== null)    ReservationController::update($id, $body);
        elseif ($method === 'DELETE' && $id !== null) ReservationController::destroy($id);
        else respond404();
        break;

    // --- DASHBOARD ---
    case 'dashboard':
        Auth::requireAuth();
        if ($method === 'GET') DashboardController::index();
        else respond404();
        break;

    // --- Route inconnue ---
    default:
        respond404();
        break;
}

// ============================================================
// Helpers réponses
// ============================================================

function respond404(): void {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Route introuvable.'
    ]);
    exit;
}