<?php
require_once 'config/Database.php';
require_once 'models/Article.php';
$db = new Database();
$pdo = $db->getConnection();
$articleObj = new Article($pdo);
$articles = $articleObj->findAll();
require_once 'views/list.php';
?>