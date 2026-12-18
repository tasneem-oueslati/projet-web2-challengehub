<?php
require_once __DIR__ . "/../helpers.php";
require_once __DIR__ . "/../models/Comment.php";

require_login();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $content = trim($_POST['content'] ?? '');
    if ($content !== '') {
        $commentModel = new Comment();
        $commentModel->add(
            $_SESSION['user_id'],
            (int)($_POST['defi_id'] ?? 0),
            (int)($_POST['participation_id'] ?? 0),
            $content
        );
    }
}

header("Location: /challengehub/index.php");
exit();
