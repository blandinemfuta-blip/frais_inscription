<?php 
      session_start();
      require_once('../bdd/connexion.php');
      require_once('../model/update-paiement.php');
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php require_once("header.php") ?>

</head>

<body class="animsition">
    <div class="page-wrapper">
            <div class="container">
                <div class="login-wrap">
                    <div class="login-content">
                        <div class="login-logo">
                            <h3>EDITION PAIEMENT</h3>
                        </div>
                        <div class="login-form">
                            <form action="" method="post">
                                <div class="form-group">
                                    <label class="control-label">Code Elève</label>
                                        <select name="code_eleve" class="form-control">
                                            <?php
                                                $ps=$pdo->prepare("SELECT * FROM eleve");
                                                $ps->execute();
                                                ?>
                                                    <option disabled="disabled">
                                                        Choisissez une rubrique
                                                    </option>
                                                    <?php
                                                while ($s=$ps->fetch(PDO::FETCH_OBJ)) {
                                                    ?>
                                                    <option value="<?php echo $s->code_eleve; ?>">
                                                        <?php echo $s->code_eleve."-".$s->nom."- ".$s->postnom." (".$s->montant."$)"; ?>
                                                    </option>
                                                    <?php
                                                }
                                            ?>
                                        </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Montant Payer($)</label>
                                    <input
                                        type="number"
                                        class="form-control form-control-lg"
                                        placeholder="Montant_payer" name="montant_payer" value="<?= $userinfo['montant_payer'] ?>"
                                    />
                                </div>
                                <button class="au-btn au-btn--block au-btn--green m-b-20" type="submit" name="envoie">Edition</button>
                            </form>
                            <a href="paiement.php">Retour</a>
                          <?php if(isset($erreur))
                                echo "<font color='red'>".$erreur."</font>";
                             ?>
                        </div>
                    </div>
            </div>
        </div>

    </div>

    <?php require_once('footer.php'); ?>

</body>

</html>
<!-- end document-->