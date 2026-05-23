
<?php
require_once '../config/database.php';
require_once '../models/Article.php';
// Recuperation de l’id depuis l’URL (?id=3)
// Le cast (int) force la valeur en entier :
// si on recoit "abc", ca devient 0 (invalide)

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    die("Identifiant d’article invalide.");
}

 // Connexion et recherche de l’article
$database = new Database();
$pdo = $database->getConnection();
$articleObj = new Article($pdo);
$article = $articleObj->findById($id);

 // Si aucun article n’a cet id, findById retourne false
if (!$article) {
    die("Article introuvable.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['titre']) ?></title>

</head>
<body>
     <h1><?= htmlspecialchars($article['titre']) ?></h1>
    <p>
        <em>
            <?= htmlspecialchars($article['auteur']) ?>
            <?= htmlspecialchars($article['created_at'] ?? '') ?>
        </em>
    </p>
    <hr>
    <!-- nl2br() convertit les retours a la ligne en <br>-->
    <p><?= nl2br(htmlspecialchars($article['contenu'])) ?></p>
    <hr>

    <a href="../index.php">Retour a la liste</a>
    &nbsp;|&nbsp;
    <a href="../update.php?id=<?= $article['id'] ?>">Modifier cet article</a>
</body>
</html>