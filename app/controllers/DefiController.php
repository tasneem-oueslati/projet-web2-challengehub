<?php
require_once __DIR__ . "/../helpers.php";
require_once __DIR__ . "/../models/Defi.php";

require_login();

$defi = new Defi();
$action = $_GET['action'] ?? '';

/* CRÉER UN DÉFI */
if ($action === 'create' && $_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = $_POST['category'] ?? '';
    if ($category === "Autre" && !empty($_POST['other_category'])) {
        $category = trim($_POST['other_category']);
    }
    $deadline = $_POST['deadline'] ?? '';

    if ($title === '' || $description === '') {
        die("Le titre et la description sont obligatoires.");
    }

    $defi->create($title, $description, $_SESSION['user_id'], $category,
                  $deadline !== '' ? $deadline : null, save_upload('image'));
    header("Location: /challengehub/app/views/profile.php");
    exit();
}

/* MODIFIER UN DÉFI (seulement le sien) */
if ($action === 'update' && $_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST['id'] ?? 0);
    $existing = $defi->getById($id);
    if (!$existing || $existing['user_id'] != $_SESSION['user_id']) {
        http_response_code(403);
        die("Vous ne pouvez modifier que vos propres défis.");
    }

    $defi->update(
        $id,
        trim($_POST['title'] ?? ''),
        trim($_POST['description'] ?? ''),
        trim($_POST['category'] ?? ''),
        ($_POST['deadline'] ?? '') !== '' ? $_POST['deadline'] : null,
        save_upload('image')
    );
    header("Location: /challengehub/app/views/profile.php");
    exit();
}

/* SUPPRIMER UN DÉFI (seulement le sien, uniquement en POST) */
if ($action === 'delete' && $_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST['id'] ?? 0);
    $existing = $defi->getById($id);
    if (!$existing || $existing['user_id'] != $_SESSION['user_id']) {
        http_response_code(403);
        die("Vous ne pouvez supprimer que vos propres défis.");
    }
    $defi->delete($id);
    header("Location: /challengehub/app/views/profile.php");
    exit();
}

header("Location: /challengehub/index.php");
exit();
