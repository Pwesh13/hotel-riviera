<?php

// ============================================================
// controllers/DashboardController.php
// Données synthétiques pour le tableau de bord
// ============================================================

class DashboardController {

    // GET /dashboard
    public static function index(): void {
        $pdo  = getDB();
        $hoje = date('Y-m-d');

        // --- Statut des chambres ---
        $stmtChambres = $pdo->query("
            SELECT statut, COUNT(*) AS total
            FROM chambre
            GROUP BY statut
        ");
        $statutsRaw = $stmtChambres->fetchAll();

        // On transforme en objet lisible : { disponible: 20, occupee: 8, maintenance: 2 }
        $chambres = ['disponible' => 0, 'occupee' => 0, 'maintenance' => 0];
        foreach ($statutsRaw as $row) {
            $chambres[$row['statut']] = (int)$row['total'];
        }
        $chambres['total'] = array_sum($chambres);

        // --- Réservations du jour ---
        $stmtAujourdhui = $pdo->prepare("
            SELECT COUNT(*) FROM reservation
            WHERE etat IN ('en_attente', 'confirmee')
              AND date_debut <= ? AND date_fin > ?
        ");
        $stmtAujourdhui->execute([$hoje, $hoje]);
        $reservations_actives = (int)$stmtAujourdhui->fetchColumn();

        // --- Arrivées aujourd'hui ---
        $stmtArrivees = $pdo->prepare("
            SELECT r.id_reservation, r.date_debut, r.date_fin, r.nb_nuits, r.etat,
                   c.numero AS numero_chambre, t.nom_type,
                   cl.nom AS client_nom, cl.prenom AS client_prenom
            FROM reservation r
            JOIN chambre c      ON r.id_chambre = c.id_chambre
            JOIN type_chambre t ON c.id_type    = t.id_type
            JOIN client cl      ON r.id_client  = cl.id_client
            WHERE r.date_debut = ? AND r.etat IN ('en_attente', 'confirmee')
            ORDER BY c.numero ASC
        ");
        $stmtArrivees->execute([$hoje]);
        $arrivees = $stmtArrivees->fetchAll();

        // --- Départs aujourd'hui ---
        $stmtDeparts = $pdo->prepare("
            SELECT r.id_reservation, r.date_fin, r.nb_nuits,
                   c.numero AS numero_chambre, t.nom_type,
                   cl.nom AS client_nom, cl.prenom AS client_prenom
            FROM reservation r
            JOIN chambre c      ON r.id_chambre = c.id_chambre
            JOIN type_chambre t ON c.id_type    = t.id_type
            JOIN client cl      ON r.id_client  = cl.id_client
            WHERE r.date_fin = ? AND r.etat IN ('confirmee', 'terminee')
            ORDER BY c.numero ASC
        ");
        $stmtDeparts->execute([$hoje]);
        $departs = $stmtDeparts->fetchAll();

        // --- Réservations à venir (7 prochains jours) ---
        $dans7jours = date('Y-m-d', strtotime('+7 days'));
        $stmtAVenir = $pdo->prepare("
            SELECT r.id_reservation, r.date_debut, r.date_fin, r.nb_nuits, r.prix_total,
                   c.numero AS numero_chambre, t.nom_type,
                   cl.nom AS client_nom, cl.prenom AS client_prenom
            FROM reservation r
            JOIN chambre c      ON r.id_chambre = c.id_chambre
            JOIN type_chambre t ON c.id_type    = t.id_type
            JOIN client cl      ON r.id_client  = cl.id_client
            WHERE r.date_debut > ? AND r.date_debut <= ?
              AND r.etat IN ('en_attente', 'confirmee')
            ORDER BY r.date_debut ASC
        ");
        $stmtAVenir->execute([$hoje, $dans7jours]);
        $a_venir = $stmtAVenir->fetchAll();

        // --- Chambres en maintenance ---
        $stmtMaintenance = $pdo->prepare("
            SELECT c.id_chambre, c.numero, c.etage, c.description, t.nom_type
            FROM chambre c
            JOIN type_chambre t ON c.id_type = t.id_type
            WHERE c.statut = 'maintenance'
            ORDER BY c.numero ASC
        ");
        $stmtMaintenance->execute();
        $en_maintenance = $stmtMaintenance->fetchAll();

        // --- Taux d'occupation (mois en cours) ---
        $debut_mois = date('Y-m-01');
        $fin_mois   = date('Y-m-t');
        $nb_chambres_total = $chambres['total'];
        $nb_jours_mois     = (int)date('t');

        $stmtTaux = $pdo->prepare("
            SELECT SUM(LEAST(date_fin, ?) - GREATEST(date_debut, ?)) AS jours_occupes
            FROM reservation
            WHERE etat IN ('confirmee', 'terminee')
              AND date_fin > ? AND date_debut < ?
        ");
        $stmtTaux->execute([$fin_mois, $debut_mois, $debut_mois, $fin_mois]);
        $jours_occupes = (int)$stmtTaux->fetchColumn();
        $capacite_totale = $nb_chambres_total * $nb_jours_mois;
        $taux_occupation = $capacite_totale > 0
            ? round(($jours_occupes / $capacite_totale) * 100, 1)
            : 0;

        // --- Réponse finale ---
        echo json_encode([
            'success' => true,
            'data'    => [
                'chambres'             => $chambres,
                'reservations_actives' => $reservations_actives,
                'arrivees_aujourdhui'  => $arrivees,
                'departs_aujourdhui'   => $departs,
                'reservations_a_venir' => $a_venir,
                'chambres_maintenance' => $en_maintenance,
                'taux_occupation_mois' => $taux_occupation,  // en %
                'date'                 => $hoje,
            ]
        ]);
    }
}