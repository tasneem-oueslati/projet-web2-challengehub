<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user_id'])){
    header("Location: /challengehub/app/views/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter un Défi</title>
<link rel="stylesheet" href="../../public/css/add_defi.css">
<script src="/challengehub/public/js/script.js"></script>
</head>

<body>

<div class="card">

<h2>Ajouter un défi</h2>

<form action="../controllers/DefiController.php?action=create" method="POST" enctype="multipart/form-data">

<div class="input-group">
<input type="text" name="title" placeholder="Titre" required>
</div>

<div class="input-group">
<textarea name="description" placeholder="Description" required></textarea>
</div>

<div class="input-group">
<label>Catégorie</label>
<select name="category" id="categorySelect" required onchange="toggleOtherCategory()">
<option value="">-- Choisir une catégorie --</option>
<option value="Développement Web">Développement Web</option>
<option value="Mobile">Mobile</option>
<option value="Intelligence Artificielle">Intelligence Artificielle</option>
<option value="Design">Design</option>
<option value="Autre">Autre</option>
</select>
</div>

<div id="otherCategoryDiv" style="display:none;">
<label>Votre catégorie</label>
<input type="text" name="other_category">
</div>

<div class="input-group">
<label>Date limite</label>
<input type="date" name="deadline" required>
</div>

<div class="input-group">
<label>Image (optionnelle)</label>
<input type="file" name="image" accept="image/*">
</div>

<button type="submit">Ajouter le défi</button>

</form>

</div>

</body>
</html>