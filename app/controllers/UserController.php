<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../models/User.php";

class UserController {

    private $pdo;
    private $userModel;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->connect();
        $this->userModel = new User();
    }

    public function register($data) {
        if($_SERVER["REQUEST_METHOD"] === "POST") {
            $name = trim($data['name']);
            $email = trim($data['email']);
            $password = $data['password'];

            if($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6){
                echo "Nom, e-mail valide et mot de passe (6 caractères minimum) obligatoires.";
                return;
            }

            if($this->userModel->register($name, $email, $password)){
                header("Location: /challengehub/app/views/login.php");
                exit();
            } else {
                echo "Erreur inscription : email déjà utilisé ?";
            }
        }
    }

    public function login($data){
        if($_SERVER["REQUEST_METHOD"] === "POST") {
            $email = trim($data['email']);
            $password = $data['password'];

            $result = $this->userModel->login($email, $password);

            if($result){
                $_SESSION['user_id'] = $result['id'];
                $_SESSION['user_name'] = $result['name'];
                $_SESSION['user_role'] = $result['role'] ?? 'user';

                header("Location: /challengehub/index.php");
                exit();
            } else {
                echo "Email ou mot de passe incorrect";
            }
        }
    }
    
    public function logout() {
        session_destroy();
        header("Location: /challengehub/app/views/login.php");
        exit();
    }

    public function deleteAccount() {
        if(isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];

            $this->userModel->deleteUser($user_id);


            session_destroy();
            header("Location: /challengehub/index.php");
            exit();
        }
    }

    public function editProfile($data){
        if(isset($_SESSION['user_id']) && $_SERVER["REQUEST_METHOD"] === "POST") {
            $user_id = $_SESSION['user_id'];
            $name = trim($data['name']);
            $email = trim($data['email']);

            $this->userModel->updateProfile($user_id,$name,$email);


            header("Location: /challengehub/app/views/profile.php");
            exit();
        }
    }

    public function getUser($user_id){
        return $this->userModel->getUserById($user_id); 

    }
}
?>