<?php
require_once 'config/Database.php';
require_once 'models/Article.php';

// Recuperation de l’id dans l’URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("Identifiant invalide.");
}

$database = new Database();
$pdo = $database->getConnection();
$articleObj = new Article($pdo);

// -----------------------------------------------
// CAS 1 : Le formulaire est soumis (methode POST)
// -----------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');

    if (empty($titre) || empty($contenu) || empty($auteur)) {
        die("Tous les champs sont obligatoires.");
    }

    $articleObj->setTitre($titre);
    $articleObj->setContenu($contenu);
    $articleObj->setAuteur($auteur);

    if ($articleObj->update($id)) {
        header('Location: index.php');
        exit;
    } else {
        die("Erreur lors de la mise à jour.");
    }
}

// -----------------------------------------------
// CAS 2 : Premiere visite de la page (methode GET)
// On affiche le formulaire pre-rempli
// -----------------------------------------------
$article = $articleObj->findById($id);

if (!$article) {
    die("Article introuvable.");
}

require_once 'views/form_edit.php';
