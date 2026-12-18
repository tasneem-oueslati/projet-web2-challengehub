<?php
require_once __DIR__ . "/../helpers.php";
require_once __DIR__ . "/../models/Participation.php";

require_login();

$participation = new Participation();
$action = $_REQUEST['action'] ?? null;

switch ($action) {
    case 'add':
        if ($_SERVER["REQUEST_METHOD"] !== "POST") die("Méthode invalide");
        $defi_id = (int)($_POST['defi_id'] ?? 0);
        if ($participation->alreadyParticipated($_SESSION['user_id'], $defi_id)) {
            die("Vous avez déjà participé à ce défi.");
        }
        $participation->add(
            $_SESSION['user_id'],
            $defi_id,
            trim($_POST['description'] ?? ''),
            save_upload('image'),
            clean_link($_POST['external_link'] ?? '')
        );
        header("Location: /challengehub/index.php");
        exit();

    case 'delete':
        // La suppression se fait en POST (un simple lien pourrait être déclenché à l'insu de l'utilisateur).
        if ($_SERVER["REQUEST_METHOD"] !== "POST") die("Méthode invalide");
        $id = (int)($_POST['id'] ?? 0);
        if (!$id) die("Participation invalide");
        $participation->delete($id, $_SESSION['user_id']);
        header("Location: /challengehub/index.php");
        exit();

    case 'update':
        if ($_SERVER["REQUEST_METHOD"] !== "POST") die("Méthode invalide");
        $id = (int)($_POST['id'] ?? 0);
        if (!$id) die("Participation invalide");
        $participation->update(
            $id,
            $_SESSION['user_id'],
            trim($_POST['description'] ?? ''),
            clean_link($_POST['external_link'] ?? ''),
            save_upload('image')
        );
        header("Location: /challengehub/index.php");
        exit();

    default:
        die("Action invalide");
}
