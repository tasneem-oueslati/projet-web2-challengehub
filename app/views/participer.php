<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../app/views/login.php");
    exit();
}

if (!isset($_GET['defi_id'])) {
    die("Défi invalide");
}

$defi_id = $_GET['defi_id'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Participation Challenge</title>

<link rel="stylesheet" href="../../public/css/participercss.css">


</head>

<body>

<div class="participation-container">

<div class="participation-card">

<h2>Soumettre votre participation</h2>

<form method="POST" action="../controllers/ParticipationController.php?action=add" enctype="multipart/form-data">

<input type="hidden" name="defi_id" value="<?= $defi_id ?>">

<label>Description</label>
<textarea name="description" required></textarea>

<label>Image (optionnelle)</label>
<input type="file" name="image">

<label>Lien externe (optionnel)</label>
<input type="url" name="external_link">

<button type="submit" class="submit-btn">Envoyer participation</button>

</form>

</div>

</div>

</body>
</html>