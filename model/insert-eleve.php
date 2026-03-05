<?php 
if (isset($_POST['envoie'])) {

    $errors = array();

    // Validation Nom et Postnom
    if (empty($_POST['nom']) || !preg_match('/^[A-Z_]+$/', $_POST['nom'])) {
        $errors['nom'] = "Votre nom n'est pas valide (Pas d'espace, ni d'accent, en majuscule, underscore(_) pour espace)";
    }

    if (empty($_POST['postnom']) || !preg_match('/^[A-Z_]+$/', $_POST['postnom'])) {
        $errors['postnom'] = "Votre postnom n'est pas valide (Pas d'espace, ni d'accent, en majuscule, underscore(_) pour espace)";
    }

    // Validation Téléphone
    if (empty($_POST['tel']) || !preg_match('/^[0-9]+$/', $_POST['tel'])) {
        $errors['tel'] = "Votre téléphone du tuteur n'est pas valide";
    } else {
        $req = $pdo->prepare('SELECT code_eleve FROM eleve WHERE tel=?');
        $req->execute([$_POST['tel']]);
        $user = $req->fetch();
        if ($user) {
            $errors['tel'] = 'Ce téléphone du tuteur est déjà pris';
        }
        if (strlen($_POST['tel']) > 15) {
            $errors['tel'] = "Votre téléphone du tuteur est incorrect (max 15 caractères)";
        }
    }

    // Validation Montant et Montant Réduction
    if (!isset($_POST['montant']) || $_POST['montant'] <= 0) {
        $errors['montant'] = "Le montant à payer doit être supérieur à 0";
    }

    // Si pas d'erreurs, insertion
    if (empty($errors)) {
        $ps = $pdo->prepare("INSERT INTO eleve(code_eleve, nom, postnom, prenom, sexe, classe, `option`, tel, adresse, montant, annee_scol) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $params = array(
            $_POST['code_eleve'],
            $_POST['nom'],
            $_POST['postnom'],
            $_POST['prenom'],
            $_POST['sexe'],
            $_POST['classe'],
            $_POST['option'],
            $_POST['tel'],
            $_POST['adresse'],
            $_POST['montant'],
            $_POST['annee_scolaire'] 
        );

        $ps->execute($params);

        echo "<script>alert('Les données ont été bien enregistrées !');</script>";
        echo "<script>window.open('./eleve.php','_self');</script>";
        exit();
    }
}
?>
