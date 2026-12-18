<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../../config/database.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../../app/views/login.php");
    exit();
}

$id = $_GET['id'] ?? null;
if(!$id){
    die("Participation invalide");
}

$database = new Database();
$pdo = $database->connect();


$stmt = $pdo->prepare("SELECT * FROM participations WHERE id = ?");
$stmt->execute([$id]);
$part = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$part){
    die("Participation introuvable");
}


if($_SESSION['user_id'] != $part['user_id']){
    die("Accès refusé");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier Participation</title>
<link rel="stylesheet" href="../../public/css/edit_participationcss.css">


</head>

<body>

<div class="card">

<h2>Modifier votre participation</h2>

<form method="POST" action="../../app/controllers/ParticipationController.php?action=update" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $part['id'] ?>">

<div class="input-group">
<label>Description</label>
<textarea name="description" required><?= htmlspecialchars($part['description']) ?></textarea>
</div>

<div class="input-group">
<label>Lien externe</label>
<input type="url" name="external_link" value="<?= htmlspecialchars($part['external_link']) ?>">
</div>

<div class="input-group">
<label>Image (optionnelle)</label>
<input type="file" name="image">
</div>

<button type="submit">Modifier</button>

</form>

</div>

</body>
</html>