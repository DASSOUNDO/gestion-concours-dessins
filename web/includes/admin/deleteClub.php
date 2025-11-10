<?php
// includes/admin/deleteClub.php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['clubId'])) {
        throw new Exception('Requête invalide');
    }

    $clubId = intval($_POST['clubId']);
    $queries = new DrawingContestQueries();
    
    $success = $queries->deleteClub($clubId);

    echo json_encode([
        'success' => true,
        'message' => 'Club supprimé avec succès'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}