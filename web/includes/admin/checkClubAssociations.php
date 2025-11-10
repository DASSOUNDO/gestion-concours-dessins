<?php
// includes/admin/checkClubAssociations.php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET' || !isset($_GET['clubId'])) {
        throw new Exception('Requête invalide');
    }

    $clubId = intval($_GET['clubId']);
    $queries = new DrawingContestQueries();
    
    $stats = $queries->getClubStats($clubId);
    $hasDirector = $queries->hasDirector($clubId);

    echo json_encode([
        'success' => true,
        'hasDirector' => $hasDirector,
        'nombreMembres' => $stats['nombreMembres'] ?? 0
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}