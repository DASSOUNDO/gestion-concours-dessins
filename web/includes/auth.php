<?php
session_start();
require_once '../config/DrawingContestQueries.php';
require_once '../config/database.php';

class Auth {
    private $queries;
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->queries = new DrawingContestQueries();
    }

    public function login($login, $password) {
        try {
            $user = $this->queries->authenticateUser($login, $password);

            if ($user) {
                // Sécuriser la session
                session_regenerate_id(true);
                $_SESSION['user'] = $user;
                return true;
            }
            return false;
        } catch (Exception $e) {
            error_log("Erreur d'authentification : " . $e->getMessage());
            return false;
        }
    }

    public function logout() {
        session_destroy();
        return true;
    }

    public function isLoggedIn() {
        return isset($_SESSION['user']);
    }

    public function getCurrentUser() {
        return $_SESSION['user'] ?? null;
    }
}