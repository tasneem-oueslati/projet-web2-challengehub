<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/database.php";

class User {

    private $conn;  
    private $table = "users"; 

    public function __construct(){

        $database = new Database();
        $this->conn = $database->connect();
    }

    public function register($name, $email, $password){

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $name,
            $email,
            $hashed_password,
        ]);
    }

    public function login($email, $password){

        $query = "SELECT * FROM users WHERE email = ?";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['password'])){
            return $user;
        }

        return false;
    }
    public function getUserById($id){

    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([$id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function updateProfile($id,$name,$email){

    $query = "UPDATE users SET name=?, email=? WHERE id=?";
    $stmt = $this->conn->prepare($query);

    return $stmt->execute([$name,$email,$id]);
}

public function deleteUser($id){

    $query = "DELETE FROM users WHERE id=?";
    $stmt = $this->conn->prepare($query);

    return $stmt->execute([$id]);
}

}
?>
