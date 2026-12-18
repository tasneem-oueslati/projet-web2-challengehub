<?php

require_once __DIR__ . "/../../config/database.php";

class Defi {

    private $conn;

    public function __construct(){
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create($title, $description, $user_id, $category, $deadline, $image){

    $query = "INSERT INTO defis 
              (title, description, user_id, category, deadline, image) 
              VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $this->conn->prepare($query);

    return $stmt->execute([
        $title,
        $description,
        $user_id,
        $category,
        $deadline,
        $image
    ]);
}


    public function getAll(){

    $query = "SELECT defis.*, users.name AS username
              FROM defis
              JOIN users ON defis.user_id = users.id
              ORDER BY defis.created_at DESC";

    $stmt = $this->conn->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function delete($id){

    $query = "DELETE FROM defis WHERE id = ?";

    $stmt = $this->conn->prepare($query);

    return $stmt->execute([$id]);
}
public function getById($id){

    $query = "SELECT * FROM defis WHERE id = ?";

    $stmt = $this->conn->prepare($query);
    $stmt->execute([$id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
public function update($id, $title, $description, $category, $deadline, $image){

    if($image){  

        $query = "UPDATE defis 
                  SET title=?, description=?, category=?, deadline=?, image=? 
                  WHERE id=?";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $title,
            $description,
            $category,
            $deadline,
            $image,
            $id
        ]);

    } else { 

        $query = "UPDATE defis 
                  SET title=?, description=?, category=?, deadline=? 
                  WHERE id=?";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $title,
            $description,
            $category,
            $deadline,
            $id
        ]);
}
}
public function getFilteredDefis($keyword, $category, $category_custom, $sort){
    if($category === "Autre" && !empty($category_custom)){
        $category = $category_custom;
    }

    $sql = "
    SELECT d.*, u.name,
           (SELECT COUNT(*) FROM participations p WHERE p.defi_id=d.id) AS participants_count
    FROM defis d
    JOIN users u ON d.user_id = u.id
    WHERE 1
    ";

    $params = [];
    if(!empty($keyword)){
        $sql .= " AND (d.title LIKE ? OR d.description LIKE ?)";
        $params[] = "%$keyword%";
        $params[] = "%$keyword%";
    }

    if(!empty($category)){
        $sql .= " AND d.category = ?";
        $params[] = $category;
    }

    switch($sort){
        case 'date_asc': $sql .= " ORDER BY d.created_at ASC"; break;
        case 'popularity': $sql .= " ORDER BY participants_count DESC"; break;
        default: $sql .= " ORDER BY d.created_at DESC";
    }

    $stmt = $this->conn->prepare($sql);
    $stmt->execute($params);
    $defis = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach($defis as &$defi){
        $defi['user_participated'] = false;
        if(isset($_SESSION['user_id'])){
            $check = $this->conn->prepare("SELECT id FROM participations WHERE defi_id=? AND user_id=?");
            $check->execute([$defi['id'], $_SESSION['user_id']]);
            $defi['user_participated'] = (bool) $check->fetch();
        }

        $topStmt = $this->conn->prepare("
            SELECT p.id, u.name, COUNT(v.id) AS score
            FROM participations p
            JOIN users u ON p.user_id = u.id
            LEFT JOIN votes v ON p.id = v.participation_id
            WHERE p.defi_id = ?
            GROUP BY p.id
            ORDER BY score DESC
            LIMIT 3
        ");
        $topStmt->execute([$defi['id']]);
        $defi['top3'] = $topStmt->fetchAll(PDO::FETCH_ASSOC);

        $partStmt = $this->conn->prepare("
            SELECT p.*, u.name 
            FROM participations p
            JOIN users u ON p.user_id = u.id
            WHERE p.defi_id = ?
            ORDER BY p.created_at DESC
        ");
        $partStmt->execute([$defi['id']]);
        $defi['participations'] = $partStmt->fetchAll(PDO::FETCH_ASSOC);

        foreach($defi['participations'] as &$p){
            $commentStmt = $this->conn->prepare("
                SELECT c.*, u.name 
                FROM comments c
                JOIN users u ON c.user_id = u.id
                WHERE c.participation_id = ?
                ORDER BY c.created_at DESC
            ");
            $commentStmt->execute([$p['id']]);
            $p['comments'] = $commentStmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    return $defis;
}

}
?>