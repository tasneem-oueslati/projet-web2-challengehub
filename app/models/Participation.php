<?php
require_once __DIR__."/../../config/database.php";

class Participation {

    public $pdo;

    public function __construct(){
        $database = new Database();
        $this->pdo = $database->connect();
    }

    // vérifier participation existante
    public function alreadyParticipated($user_id,$defi_id){
        $stmt = $this->pdo->prepare("
        SELECT id FROM participations
        WHERE user_id=? AND defi_id=?
        ");
        $stmt->execute([$user_id,$defi_id]);

        return (bool) $stmt->fetch();
    }

    public function add($user_id,$defi_id,$description,$image,$external_link){

        $stmt = $this->pdo->prepare("
        INSERT INTO participations
        (user_id, defi_id, description, image, external_link)
        VALUES (?, ?, ?, ?, ?)
        ");

        return $stmt->execute([
            $user_id,
            $defi_id,
            $description,
            $image,
            $external_link
        ]);
    }

    public function delete($id,$user_id){

        $stmt = $this->pdo->prepare("
        DELETE FROM participations
        WHERE id=? AND user_id=?
        ");

        return $stmt->execute([$id,$user_id]);
    }

    public function getById($id){

        $stmt = $this->pdo->prepare("
        SELECT * FROM participations WHERE id=?
        ");

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id,$user_id,$description,$external_link,$image=null){

        if($image){

            $stmt = $this->pdo->prepare("
            UPDATE participations
            SET description=?, external_link=?, image=?
            WHERE id=? AND user_id=?
            ");

            return $stmt->execute([
                $description,
                $external_link,
                $image,
                $id,
                $user_id
            ]);

        }else{

            $stmt = $this->pdo->prepare("
            UPDATE participations
            SET description=?, external_link=?
            WHERE id=? AND user_id=?
            ");

            return $stmt->execute([
                $description,
                $external_link,
                $id,
                $user_id
            ]);
        }

    }

}
