<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon blog</title>
</head>
<body>
    <h1>Mon Blog</h1>
    <a href="create.php">Rediger un article</a>
    <hr>
    <?php if (empty($articles)): ?>
        <!-- Aucun article dans la base-->
        <p>Aucun article publie pour le moment.</p>
    <?php else: ?>  
    
        <!-- On parcourt le tableau $articles-->
        <!-- Chaque $article est un tableau associatif-->

        <?php foreach ($articles as $article): ?>
            <article>
                <!-- htmlspecialchars() protege contre le XSS-->
                <h2><?= htmlspecialchars($article['titre']) ?></h2>
            <p>
                <small>
                    <strong>
                    <?= htmlspecialchars($article['auteur']) ?>
                    </strong>
                        <?= htmlspecialchars($article['created_at'] ?? '') ?>
                </small>
            </p>
                <!-- Liens vers les actions possibles-->
            <p>
                <a href="views/detail.php?id=<?= $article['id'] ?>">Voir plus</a>
                &nbsp;|&nbsp;

                <a href="update.php?id=<?= $article['id'] ?>">Modifier</a>
                &nbsp;|&nbsp;

                <a href="delete.php?id=<?= $article['id'] ?>"
                onclick="return confirm('Supprimer cet article ?');">Supprimer</a>
            </p>
            </article>
            <hr>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>