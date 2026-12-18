<?php
require_once __DIR__ . "/../helpers.php";
require_once __DIR__ . "/../models/Vote.php";

require_login();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['participation_id'])) {
    $voteModel = new Vote();
    $voteModel->add($_SESSION['user_id'], (int)$_POST['participation_id']);
}

header("Location: /challengehub/index.php");
exit();
