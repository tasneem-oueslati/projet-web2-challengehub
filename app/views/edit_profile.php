<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../controllers/UserController.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$controller = new UserController();
$user = $controller->getUser($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier Profil</title>
<link rel="stylesheet" href="../../public/css/edit_profilecss.css">


</head>

<body>

<div class="card">

<h2>Modifier votre profil</h2>

<form method="POST" action="../controllers/user_action.php">

<input type="hidden" name="action" value="edit">

<div class="input-group">
<label>Nom</label>
<input type="text" name="name" value="<?= $user['name'] ?>" required>
</div>

<div class="input-group">
<label>Email</label>
<input type="email" name="email" value="<?= $user['email'] ?>" required>
</div>

<button type="submit">Modifier profil</button>

</form>

</div>

</body>
</html>