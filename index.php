<?php
session_start();

require_once "app/views/navbar.php";
require_once "app/controllers/HomeController.php";

$controller = new HomeController();
$defis = $controller->index();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Défis</title>
<link rel="stylesheet" href="public/css/indexcss.css">
<script src="public/js/script.js"></script>

</head>
<body>

 <div class="filter-container">
<form method="GET" action="index.php" class="filter-form">
    <input type="text" name="keyword" placeholder="Rechercher..." 
        value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>">

    <select name="category" id="categorySelect">
        <option value="">Toutes catégories</option>
        <option value="Développement Web" <?= (isset($_GET['category']) && $_GET['category'] === 'Développement Web') ? 'selected' : '' ?>>Développement Web</option>
        <option value="Mobile" <?= (isset($_GET['category']) && $_GET['category'] === 'Mobile') ? 'selected' : '' ?>>Mobile</option>
        <option value="Intelligence Artificielle" <?= (isset($_GET['category']) && $_GET['category'] === 'Intelligence Artificielle') ? 'selected' : '' ?>>IA</option>
        <option value="Design" <?= (isset($_GET['category']) && $_GET['category'] === 'Design') ? 'selected' : '' ?>>Design</option>
        <option value="Autre">Autre</option>
    </select>

    <input type="text" name="category_custom" id="customCategory" placeholder="Entrer une catégorie" style="display:none;">

    <select name="sort">
        <option value="date_desc" <?= (isset($_GET['sort']) && $_GET['sort'] === 'date_desc') ? 'selected' : '' ?>>Plus récents</option>
        <option value="date_asc" <?= (isset($_GET['sort']) && $_GET['sort'] === 'date_asc') ? 'selected' : '' ?>>Plus anciens</option>
        <option value="popularity" <?= (isset($_GET['sort']) && $_GET['sort'] === 'popularity') ? 'selected' : '' ?>>Plus populaires</option>
    </select>

    <button type="submit">Filtrer</button>
</form>
</div>

<?php foreach ($defis as $defi): ?>
<div class="defi-card">

    <?php if($defi['image']): ?>
        <img src="public/images/<?= htmlspecialchars($defi['image']) ?>" alt="">
    <?php endif; ?>

    <div class="card-content">
        <h3><?= htmlspecialchars($defi['title']) ?></h3>
        <p><?= htmlspecialchars($defi['description']) ?></p>
        <small>Publié par <?= htmlspecialchars($defi['name']) ?></small>
        <small>Participants : <?= $defi['participants_count'] ?></small>
        <small>Catégorie : <?= !empty($defi['category']) ? htmlspecialchars($defi['category']) : "Non définie" ?></small>
        <small>Date limite : <?= !empty($defi['deadline']) ? htmlspecialchars($defi['deadline']) : "Non définie" ?></small>

        <?php if(isset($_SESSION['user_id']) && !$defi['user_participated']): ?>
            <a href="/challengehub/app/views/participer.php?defi_id=<?= $defi['id'] ?>" class="btn participate-btn">Participer</a>
        <?php endif; ?>

        <h4>Top 3 participations :</h4>
        <?php if(!empty($defi['top3'])): ?>
            <?php $rank = 1; ?>
            <?php foreach($defi['top3'] as $top): ?>
                <div class="participation-card">
                    <strong>#<?= $rank ?></strong> - <?= htmlspecialchars($top['name']) ?> ⭐ <?= $top['score'] ?> vote(s)
                </div>
                <?php $rank++; ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <h4>Participations :</h4>
        <?php foreach($defi['participations'] as $part): ?>
            <div class="participation-card">

    <div class="participation-header">
        <h3><?= htmlspecialchars($part['name']) ?></h3>
    </div>

    <?php if(!empty($part['image'])): ?>
        <img class="participation-image" src="public/images/<?= htmlspecialchars($part['image']) ?>" alt="">
    <?php endif; ?>

    <p class="participation-description">
        <?= !empty($part['description']) ? htmlspecialchars($part['description']) : "Pas de description" ?>
    </p>

    <?php if(!empty($part['external_link'])): ?>
        <a class="external-link" href="<?= htmlspecialchars($part['external_link']) ?>" target="_blank">
            Voir le lien
        </a>
    <?php endif; ?>


    <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $part['user_id']): ?>
        <div class="participation-actions">

            <a href="app/views/edit_participation.php?id=<?= $part['id'] ?>" class="btn edit-btn">
                Modifier
            </a>

            <form method="POST" action="app/controllers/ParticipationController.php?action=delete" style="display:inline"
                  onsubmit="return confirm('Supprimer cette participation ?');">
                <input type="hidden" name="id" value="<?= $part['id'] ?>">
                <button type="submit" class="btn delete-btn">Supprimer</button>
            </form>

        </div>
    <?php endif; ?>


    <?php if(isset($_SESSION['user_id'])): ?>

        <form method="POST" action="app/controllers/vote.php" class="vote-form">
            <input type="hidden" name="participation_id" value="<?= $part['id'] ?>">
            <button class="btn vote-btn">⭐ Voter</button>
        </form>

        <div class="comment-form">
            <h4>Ajouter un commentaire</h4>

            <form method="POST" action="app/controllers/add_comment.php">
                <input type="hidden" name="defi_id" value="<?= $defi['id'] ?>">
                <input type="hidden" name="participation_id" value="<?= $part['id'] ?>">

                <textarea name="content" placeholder="Ajouter un commentaire"></textarea>
                <button class="btn comment-btn">Commenter</button>
            </form>
        </div>

    <?php endif; ?>


    <div class="comments-section">

        <h4>Commentaires</h4>

        <?php foreach($part['comments'] as $comment): ?>
            <div class="comment">
                <strong><?= htmlspecialchars($comment['name']) ?></strong>

                <p><?= htmlspecialchars($comment['content']) ?></p>

                <small><?= $comment['created_at'] ?></small>
            </div>
        <?php endforeach; ?>

    </div>

</div>

        <?php endforeach; ?>

    </div>

</div>
<?php endforeach; ?>


</body>
</html>