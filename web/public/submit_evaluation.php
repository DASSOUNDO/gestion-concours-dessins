<?php
header('Content-Type: application/json');


ini_set('display_errors', 0);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit;
}

try {
    // Récupération des données POST
    $numDessin = filter_input(INPUT_POST, 'numDessin', FILTER_VALIDATE_INT);
    $note = filter_input(INPUT_POST, 'note', FILTER_VALIDATE_INT);
    $commentaire = filter_input(INPUT_POST, 'commentaire', FILTER_SANITIZE_STRING);

    // Validation des données
    if (!$numDessin || !$note || $note < 1 || $note > 5) {
        throw new Exception('Données invalides');
    }

    // Démarrage de la session si pas déjà active
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Vérification de l'authentification
    if (!isset($_SESSION['user']) || !isset($_SESSION['user']['numUtilisateur'])) {
        throw new Exception('Utilisateur non authentifié');
    }

    // Initialisation de la connexion à la base de données
    require_once 'Database.php';
    require_once 'DrawingContestQueries.php';

    $queries = new DrawingContestQueries();

    // Préparation des données pour l'évaluation
    $evaluationData = [
        'dateEvaluation' => date('Y-m-d H:i:s'),
        'note' => $note,
        'commentaire' => $commentaire,
        'numEvaluation' => $_SESSION['user']['numUtilisateur'],
        'numDessin' => $numDessin
    ];

    // Démarrage d'une transaction
    $queries->beginTransaction();

    try {
        // Soumission de l'évaluation
        $result = $queries->submitEvaluation($evaluationData);

        // Si tout s'est bien passé, on valide la transaction
        $queries->commit();

        // Réponse success
        echo json_encode([
            'success' => true,
            'message' => 'Évaluation enregistrée avec succès',
            'data' => [
                'numDessin' => $numDessin,
                'note' => $note,
                'dateEvaluation' => $evaluationData['dateEvaluation']
            ]
        ]);

    } catch (Exception $e) {
        // En cas d'erreur, on annule la transaction
        $queries->rollBack();
        throw $e;
    }

} catch (Exception $e) {
    // Log de l'erreur
    error_log("Erreur lors de la soumission de l'évaluation: " . $e->getMessage());
    
    // Réponse erreur
    http_response_code(400);
    echo json_encode([
        'error' => true,
        'message' => 'Erreur lors de l\'enregistrement de l\'évaluation'
    ]);
}