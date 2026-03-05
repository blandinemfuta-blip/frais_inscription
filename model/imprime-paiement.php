<?php  
	require_once '../bdd/connexion.php';
	$requete="SELECT * FROM paiement";
	$resultat=$pdo->query($requete);

	$nblmd=$pdo->prepare('SELECT SUM(montant_payer) AS prix_total FROM paiement');
     $nblmd->execute();
     $nblmd=$nblmd->fetch()['prix_total'];

	$c=1;