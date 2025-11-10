<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/DrawingContestQueries.php';

header('Content-Type: application/json');

$year = isset($_GET['year']) ? $_GET['year'] : null;

try {
    $queries = new DrawingContestQueries();
    $evaluatedDrawings = $queries->getEvaluatedDrawingsByYear($year);
    echo json_encode($evaluatedDrawings);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>