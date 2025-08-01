<?php
require_once '../Config/connexion.php';

class Archive {
    private $pdo;

    public function __construct() {
        global $pdo;
        if (!$pdo) {
            throw new Exception("Erreur de connexion à la base de données.");
        }
        $this->pdo = $pdo;
    }

    public function upload($user_id, $title, $description, $file_path, $file_size) {
        $stmt = $this->pdo->prepare("INSERT INTO archives (user_id, title, description, file_path, file_size) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt->execute([$user_id, $title, $description, $file_path, $file_size])) {
            throw new Exception("Échec de l'enregistrement de l'archive dans la base de données.");
        }
        return true;
    }

    public function getAllArchives() {
        $stmt = $this->pdo->query("
            SELECT a.*, u.username 
            FROM archives a 
            JOIN users u ON a.user_id = u.id
            ORDER BY a.created_at DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getArchiveById($id) {
        $stmt = $this->pdo->prepare("
            SELECT a.*, u.username 
            FROM archives a 
            JOIN users u ON a.user_id = u.id 
            WHERE a.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function searchArchives($search_term, $date = null) {
        $query = "
            SELECT a.*, u.username 
            FROM archives a 
            JOIN users u ON a.user_id = u.id 
            WHERE (a.title LIKE ? OR a.description LIKE ? OR u.username LIKE ?)
        ";
        $params = ["%$search_term%", "%$search_term%", "%$search_term%"];

        if ($date) {
            $query .= " AND DATE(a.created_at) = ?";
            $params[] = $date;
        }

        $query .= " ORDER BY a.created_at DESC";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>