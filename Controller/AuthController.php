<?php
// Activer l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Démarrer la session au début du fichier
session_start();

require_once '../Model/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function handleRequest() {
        if (isset($_POST['action'])) {
            if ($_POST['action'] === 'register') {
                $this->register();
            } elseif ($_POST['action'] === 'login') {
                $this->login();
            } elseif ($_POST['action'] === 'create_user' && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
                $this->createUser();
            } elseif ($_POST['action'] === 'logout') {
                $this->logout();
            } else {
                header('Location: ../View/landing.php?error=Action non reconnue');
                exit();
            }
        } else {
            header('Location: ../View/landing.php?error=Aucune action spécifiée');
            exit();
        }
    }

    private function register() {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($username) || empty($password)) {
            header('Location: ../View/register.php?error=Champs obligatoires manquants');
            exit();
        }

        try {
            if ($this->userModel->register($username, $password)) {
                header('Location: ../View/login.php?success=Inscription réussie, connectez-vous.');
            } else {
                header('Location: ../View/register.php?error=Erreur lors de l\'inscription.');
            }
        } catch (Exception $e) {
            header('Location: ../View/register.php?error=' . urlencode($e->getMessage()));
        }
        exit();
    }

    private function login() {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($username) || empty($password)) {
            header('Location: ../View/login.php?error=Champs obligatoires manquants');
            exit();
        }

        try {
            $user = $this->userModel->login($username, $password);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                if ($user['role'] === 'admin') {
                    header('Location: ../View/admin_dashboard.php');
                } else {
                    header('Location: ../View/dashboard.php');
                }
            } else {
                header('Location: ../View/login.php?error=Identifiants incorrects.');
            }
        } catch (Exception $e) {
            header('Location: ../View/login.php?error=' . urlencode($e->getMessage()));
        }
        exit();
    }

    private function createUser() {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role = $_POST['role'] ?? 'user';

        if (empty($username) || empty($password)) {
            header('Location: ../View/admin_dashboard.php?error=Champs obligatoires manquants');
            exit();
        }

        try {
            if ($this->userModel->register($username, $password, $role)) {
                header('Location: ../View/admin_dashboard.php?success=Utilisateur créé avec succès.');
            } else {
                header('Location: ../View/admin_dashboard.php?error=Erreur lors de la création de l\'utilisateur.');
            }
        } catch (Exception $e) {
            header('Location: ../View/admin_dashboard.php?error=' . urlencode($e->getMessage()));
        }
        exit();
    }

    private function logout() {
        session_destroy();
        header('Location: ../View/landing.php');
        exit();
    }
}

// Exécuter le contrôleur
$controller = new AuthController();
$controller->handleRequest();
?>