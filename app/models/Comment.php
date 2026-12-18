<?php
require_once __DIR__ . "/../../config/database.php";

class Comment {

    private $pdo;

    public function __construct(){
        $database = new Database();
        $this->pdo = $database->connect();
    }

    public function add($user_id, $defi_id, $participation_id, $content){
        $stmt = $this->pdo->prepare("
            INSERT INTO comments (user_id, defi_id, participation_id, content, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");
        return $stmt->execute([$user_id, $defi_id, $participation_id, $content]);
    }

    public function getByParticipation($participation_id){
        $stmt = $this->pdo->prepare("
            SELECT c.*, u.name AS username
            FROM comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.participation_id = ?
            ORDER BY c.created_at ASC
        ");
        $stmt->execute([$participation_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($comment_id, $user_id){
        $stmt = $this->pdo->prepare("
            DELETE FROM comments
            WHERE id = ? AND user_id = ?
        ");
        return $stmt->execute([$comment_id, $user_id]);
    }
}
?>
