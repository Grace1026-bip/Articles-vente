<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier l’article</title>
</head>
<body>

    <h1>Modifier l’article</h1>
    <!-- Le formulaire envoie en POST vers update.php avec l’id dans l’URL -->
    <form action="../update.php?id=<?= urlencode($id) ?>" method="post">

        <label for="titre">Titre :</label><br>
        <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($article['titre']) ?>" required>
        <br><br>

        <label for="auteur">Auteur :</label><br>
        <input type="text" id="auteur" name="auteur" value="<?= htmlspecialchars($article['auteur']) ?>" required>
        <br><br>

        <label for="contenu">Contenu :</label><br>
        <textarea id="contenu" name="contenu" rows="8" cols="60" required><?= htmlspecialchars($article['contenu']) ?></textarea>
        <br><br>

        <button type="submit">Enregistrer les modifications</button>

    </form>

    <br>
    <a href="../index.php">Annuler</a>

</body>
</html>
