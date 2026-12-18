<?php
require_once __DIR__ . "/../../config/database.php";

class Vote {

    private $pdo;

    public function __construct(){
        $database = new Database();
        $this->pdo = $database->connect();
    }

    
    public function hasVoted($user_id, $participation_id){
        $stmt = $this->pdo->prepare("
            SELECT id FROM votes
            WHERE user_id = ? AND participation_id = ?
        ");
        $stmt->execute([$user_id, $participation_id]);
        return (bool) $stmt->fetch();
    }

    
    public function add($user_id, $participation_id){
        if(!$this->hasVoted($user_id, $participation_id)){
            $stmt = $this->pdo->prepare("
                INSERT INTO votes (user_id, participation_id)
                VALUES (?, ?)
            ");
            return $stmt->execute([$user_id, $participation_id]);
        }
        return false;
    }

    
    public function countVotes($participation_id){
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) AS total FROM votes
            WHERE participation_id = ?
        ");
        $stmt->execute([$participation_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
}
?>
