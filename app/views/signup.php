<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription</title>

<link rel="stylesheet" href="../../public/css/signupcss.css">

</head>

<body>

<div class="signup-container">
<div class="signup-card">

<div class="signup-icon">👤</div>
<h2>Inscription</h2>

<form action="../controllers/user_action.php" method="POST">

<input type="hidden" name="action" value="register">

<input type="text" name="name" placeholder="Nom" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Mot de passe" required>

<button type="submit" class="signup-btn">S'inscrire</button>

<p class="login-text">
Déjà un compte ? <a href="login.php">Connexion</a>
</p>

</form>

</div>
</div>

</body>
</html>