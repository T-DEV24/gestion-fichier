<?php
// Activer l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Démarrer la session au début du fichier
session_start();

require_once '../Model/Archive.php';

class ArchiveController {
    private $archiveModel;

    public function __construct() {
        $this->archiveModel = new Archive();
    }

    public function handleRequest() {
        if (isset($_POST['action'])) {
            if ($_POST['action'] === 'upload' && isset($_SESSION['user_id'])) {
                $this->upload();
            } elseif ($_POST['action'] === 'search') {
                $this->search();
            } else {
                header('Location: ../View/dashboard.php?error=Action non reconnue');
                exit();
            }
        } else {
            header('Location: ../View/dashboard.php?error=Aucune action spécifiée');
            exit();
        }
    }

    private function upload() {
        // Vérifier les champs du formulaire
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $file = $_FILES['file'] ?? null;

        if (empty($title) || !$file) {
            header('Location: ../View/dashboard.php?error=Champs obligatoires manquants');
            exit();
        }

        // Vérifier les erreurs d'upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errorMsg = $this->getUploadErrorMessage($file['error']);
            header('Location: ../View/dashboard.php?error=' . urlencode($errorMsg));
            exit();
        }

        // Vérifier la taille du fichier (optionnel, ex. max 10MB)
        $maxFileSize = 10 * 1024 * 1024; // 10MB
        if ($file['size'] > $maxFileSize) {
            header('Location: ../View/dashboard.php?error=Fichier trop volumineux (max 10MB)');
            exit();
        }

        // Définir le chemin de destination
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true)) {
                header('Location: ../View/dashboard.php?error=Impossible de créer le dossier uploads');
                exit();
            }
        }

        // Générer un nom de fichier unique pour éviter les conflits
        $fileName = uniqid() . '_' . basename($file['name']);
        $filePath = $uploadDir . $fileName;

        // Déplacer le fichier
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            $fileSize = $file['size'];
            try {
                if ($this->archiveModel->upload($_SESSION['user_id'], $title, $description, $filePath, $fileSize)) {
                    header('Location: ../View/dashboard.php?success=Archive uploadée avec succès');
                } else {
                    // Supprimer le fichier si l'insertion échoue
                    unlink($filePath);
                    header('Location: ../View/dashboard.php?error=Erreur lors de l\'enregistrement de l\'archive');
                }
            } catch (Exception $e) {
                // Supprimer le fichier en cas d'erreur
                unlink($filePath);
                header('Location: ../View/dashboard.php?error=' . urlencode($e->getMessage()));
            }
        } else {
            header('Location: ../View/dashboard.php?error=Erreur lors du déplacement du fichier');
        }
        exit();
    }

    private function search() {
        $search_term = trim($_POST['search_term'] ?? '');
        $date = !empty($_POST['date']) ? $_POST['date'] : null;

        try {
            $archives = $this->archiveModel->searchArchives($search_term, $date);
            $_SESSION['search_results'] = $archives;
            header('Location: ../View/dashboard.php');
        } catch (Exception $e) {
            header('Location: ../View/dashboard.php?error=' . urlencode($e->getMessage()));
        }
        exit();
    }

    // Fonction pour obtenir un message d'erreur d'upload clair
    private function getUploadErrorMessage($errorCode) {
        switch ($errorCode) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return "Fichier trop volumineux";
            case UPLOAD_ERR_PARTIAL:
                return "Fichier partiellement uploadé";
            case UPLOAD_ERR_NO_FILE:
                return "Aucun fichier uploadé";
            case UPLOAD_ERR_NO_TMP_DIR:
                return "Dossier temporaire manquant";
            case UPLOAD_ERR_CANT_WRITE:
                return "Échec de l'écriture sur le disque";
            case UPLOAD_ERR_EXTENSION:
                return "Upload stoppé par une extension PHP";
            default:
                return "Erreur inconnue lors de l'upload";
        }
    }
}

// Exécuter le contrôleur
$controller = new ArchiveController();
$controller->handleRequest();
?>