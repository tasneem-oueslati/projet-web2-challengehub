<?php
require_once "../controllers/UserController.php";

$controller = new UserController();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action){
    case 'register':
        $controller->register($_POST);
        break;

    case 'login':
        $controller->login($_POST);
        break;

    case 'logout':
        $controller->logout();
        break;

    case 'delete':
        $controller->deleteAccount();
        break;

    case 'edit':
        $controller->editProfile($_POST);
        break;
    
    default:
        echo "Action non définie";
}
