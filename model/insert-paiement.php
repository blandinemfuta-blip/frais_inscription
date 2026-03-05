<?php
if (isset($_POST['envoie'])) {
    $code = $_POST['code_eleve'];
    $montant2 = floatval($_POST['montant_payer']);

    // Vérification du montant
    if ($montant2 <= 0) {
        echo "<script>alert('Le montant à payer doit être supérieur à 0');</script>";
        echo "<script>window.location.href='./add-paiement.php';</script>";
        exit();
    }

    // Recherche de l'élève
    $requser = $pdo->prepare("SELECT * FROM eleve WHERE code_eleve = ?");
    $requser->execute([$code]);
    $userinfo = $requser->fetch();

    if (!$userinfo) {
        echo "<script>alert('Élève non trouvé');</script>";
        echo "<script>window.location.href='./add-paiement.php';</script>";
        exit();
    }

    $montant1 = floatval($userinfo['montant']);

    // Vérification des conditions
    if ($montant2 > $montant1) {
        echo "<script>alert('Le montant payé ne peut pas dépasser le montant restant à payer');</script>";
        echo "<script>window.location.href='./add-paiement.php';</script>";
        exit();
    }

    if ($montant1 == 0) {
        echo "<script>alert('L\'élève est déjà en ordre avec les frais scolaires');</script>";
        echo "<script>window.location.href='./paiement.php';</script>";
        exit();
    }

    // Mise à jour du reste
    $reste = $montant1 - $montant2;

    $update = $pdo->prepare("UPDATE eleve SET montant_net = ? WHERE code_eleve = ?");
    $update->execute([$reste, $code]);

    // Enregistrement du paiement
    $insert = $pdo->prepare("
        INSERT INTO paiement (code_eleve, montant_a_payer, montant_payer, annee)
        VALUES (?, ?, ?, ?)
    ");
    $insert->execute([$code, $montant1, $montant2, $userinfo['annee_scol']]);

    echo "<script>alert('Le paiement a été enregistré avec succès !');</script>";
    echo "<script>window.location.href='./paiement.php';</script>";
}
?>
