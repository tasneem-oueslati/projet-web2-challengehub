<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">

<link rel="stylesheet" href="../../public/css/navbarcss.css">


</head>

<body>

<nav class="navbar-challengehub">

<div class="nav-left">

<a href="http://localhost/challengehub/index.php" class="logo">
<img src="http://localhost/challengehub/public/images/logo2.png" alt="ChallengeHub Logo">
</a>

<a href="http://localhost/challengehub/index.php">Accueil</a>

<a href="http://localhost/challengehub/app/views/profile.php">Profil</a>

<?php if(isset($_SESSION['user_id'])): ?>

<a href="http://localhost/challengehub/app/views/add_defi.php">Ajouter Défis</a>

</div>

<div class="nav-right">
<a class="logout"
href="http://localhost/challengehub/app/controllers/user_action.php?action=logout">
Déconnexion
</a>
</div>

<?php else: ?>

</div>

<div class="nav-right">

<a href="http://localhost/challengehub/app/views/login.php">Login</a>

<a class="signup"
href="http://localhost/challengehub/app/views/signup.php">
Signup
</a>

</div>

<?php endif; ?>

</nav>

</body>
</html>
