<?php

	require_once ’config / database .php ’;
	require_once ’models / Article .php ’;

	// Recuperation et validation de l’identifiant
	$id = isset ( $_GET [’id ’]) ? (int) $_GET [’id ’] : 0;
	if ($id <= 0) {
		die(" Identifiant invalide .");
	}
	// Connexion a la base
	$database = new Database ();
	$pdo = $database -> getConnection ();
	$articleObj = new Article ( $pdo );

	// On appelle delete () avec l’id recu
	if ( $articleObj -> delete ($id )) {
	// Suppression reussie : retour a la liste
		header (’Location : index . php ’);
		exit ;
	} else {
		die(" Erreur lors de la suppression .");
	}
?>