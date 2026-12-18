<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../models/Defi.php";

if(!isset($_SESSION['user_id'])){
    header("Location: /challengehub/app/views/login.php");
    exit();
}

if(!isset($_GET['id'])){
    echo "Défi non spécifié";
    exit();
}

$defi = new Defi();

$p = $defi->getById($_GET['id']);

if(!$p || $p['user_id'] != $_SESSION['user_id']){
    echo "Accès refusé";
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier Défi</title>
<link rel="stylesheet" href="../../public/css/edit_defi.css">

</head>

<body>

<div class="card">

<h2>Modifier le défi</h2>

<form action="../controllers/DefiController.php?action=update" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $p['id']; ?>">

<div class="input-group">
<label>Titre</label>
<input type="text" name="title"
value="<?= htmlspecialchars($p['title']); ?>" required>
</div>

<div class="input-group">
<label>Description</label>
<textarea name="description" required><?= htmlspecialchars($p['description']); ?></textarea>
</div>

<div class="input-group">
<label>Catégorie</label>
<input type="text" name="category"
value="<?= htmlspecialchars($p['category']); ?>" required>
</div>

<div class="input-group">
<label>Date limite</label>
<input type="date" name="deadline"
value="<?= $p['deadline']; ?>" required>
</div>

<div class="input-group">
<label>Nouvelle image</label>
<input type="file" name="image">
</div>

<button type="submit">Modifier le défi</button>

</form>

</div>

</body>
</html>