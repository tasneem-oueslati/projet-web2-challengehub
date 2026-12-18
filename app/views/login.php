<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion ChallengeHub</title>
<link rel="stylesheet" href="../../public/css/logincss.css">

</head>

<body>

<div class="login-container">
    <div class="login-card">

        <div class="login-icon">🔒</div>
        <h2>Connexion</h2>

        <form action="../controllers/user_action.php" method="POST">
            <input type="hidden" name="action" value="login">

            <input type="email" name="email" placeholder="Email" required>

            <input type="password" name="password" placeholder="Mot de passe" required>

            <button type="submit" class="login-btn">Se connecter</button>

            <p class="signup-text">
                Première visite ? <a href="signup.php">Créer un compte</a>
            </p>
        </form>

    </div>
</div>

</body>
</html>