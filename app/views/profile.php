<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "./navbar.php";
require_once "../controllers/UserController.php";
require_once "../models/Defi.php";
require_once "../models/Participation.php";


if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}


$userController = new UserController();
$defiModel = new Defi();
$participationModel = new Participation();

$user = $userController->getUser($_SESSION['user_id']);

$defis = array_filter($defiModel->getAll(), function($d){
    return $d['user_id'] == $_SESSION['user_id'];
});

$stmt = $participationModel->pdo->prepare("
    SELECT p.*, d.title 
    FROM participations p
    JOIN defis d ON p.defi_id = d.id
    WHERE p.user_id = ?
    ORDER BY p.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$participations = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mon Profil</title>

<link rel="stylesheet" href="../../public/css/profilecss.css">


</head>

<body>

<div class="profile-container">


<div class="profile-header">

<img class="avatar" src="/challengehub/public/images/avatar.png">

<div class="profile-info">

<h2><?= htmlspecialchars($user['name']) ?></h2>
<p><?= htmlspecialchars($user['email']) ?></p>

<div class="stats">

<div class="stat">
<h3><?= count($defis) ?></h3>
<p>Projets</p>
</div>

<div class="stat">
<h3><?= count($participations) ?></h3>
<p>Participations</p>
</div>

</div>

</div>

</div>


<div class="section">

<h3>🚀 Mes projets</h3>

<div class="projects">

<?php foreach($defis as $p): ?>

<div class="project-card">

<?php if(!empty($p['image'])): ?>
<img src="/challengehub/public/images/<?= htmlspecialchars($p['image']) ?>">
<?php endif; ?>

<div class="card-content">

<h4><?= htmlspecialchars($p['title']) ?></h4>

<div class="buttons">

<a class="btn edit"
href="/challengehub/app/views/edit_defi.php?id=<?= $p['id'] ?>">
Modifier
</a>

<form method="POST" action="../controllers/DefiController.php?action=delete" style="display:inline"
onsubmit="return confirm('Supprimer ce projet ?')">
<input type="hidden" name="id" value="<?= $p['id'] ?>">
<button type="submit" class="btn delete">Supprimer</button>
</form>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

<div class="section">

<h3>⭐ Mes participations</h3>

<div class="projects">

<?php foreach($participations as $p): ?>

<div class="project-card">

<div class="card-content">
<h4><?= htmlspecialchars($p['title']) ?></h4>
</div>

</div>

<?php endforeach; ?>

</div>

</div>


<div class="actions">

<a href="edit_profile.php">
<button class="action-btn">Modifier profil</button>
</a>

<a href="../controllers/user_action.php?action=delete"
onclick="return confirm('Supprimer votre compte ?')">
<button class="action-btn">Supprimer profil</button>
</a>


</div>

</div>

</body>
</html>
