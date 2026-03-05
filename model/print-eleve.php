<?php 
	session_start();
	require_once '../bdd/connexion.php';
	$requete="SELECT * FROM eleve";
	$resultat=$pdo->query($requete);
	$nblmd=$pdo->prepare('SELECT SUM(montant) AS prix_total FROM eleve');
     $nblmd->execute();
     $nblmd=$nblmd->fetch()['prix_total'];