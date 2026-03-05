<?php 
      session_start();
      require_once('../bdd/connexion.php');
      require_once('../model/update-eleve.php');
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
                            <h3>EDITION</h3>
                        </div>
                        <div class="login-form">
                            <form action="" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label class="control-label">Nom</label>
                                    <input
                                        type="text"
                                        class="form-control form-control-lg"
                                        placeholder="Nom de l'élève" name="nom" value="<?= $userinfo['nom'] ?>"
                                    />
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Post-Nom</label>
                                    <input
                                        type="text"
                                        class="form-control form-control-lg"
                                        placeholder="Post-Nom de l'élève" name="postnom" value="<?= $userinfo['postnom'] ?>"
                                    />
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Prenom</label>
                                    <input
                                        type="text"
                                        class="form-control form-control-lg"
                                        placeholder="Prenom de l'élève" name="prenom" value="<?= $userinfo['prenom'] ?>"
                                    />
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Sexe</label>
                                    <select name="sexe" class="form-control" autocomplete="off" required="required">
                                        <option value="M">
                                            M
                                        </option>
                                        <option value="F">
                                            F
                                        </option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Classe</label>
                                    <select name="classe" class="form-control">
                                        <?php
                                            $ps=$pdo->prepare("SELECT * FROM classe");
                                            $ps->execute();
                                            ?>
                                                <option disabled="disabled">
                                                    Choisissez une rubrique
                                                </option>
                                                <?php
                                            while ($s=$ps->fetch(PDO::FETCH_OBJ)) {
                                                ?>
                                                <option>
                                                    <?php echo $s->libelle; ?>
                                                </option>
                                                <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Option</label>
                                    <select name="option" class="form-control">
                                        <?php
                                            $ps=$pdo->prepare("SELECT * FROM option");
                                            $ps->execute();
                                            ?>
                                                <option disabled="disabled">
                                                    Choisissez une rubrique
                                                </option>
                                                <?php
                                            while ($s=$ps->fetch(PDO::FETCH_OBJ)) {
                                                ?>
                                                <option>
                                                    <?php echo $s->libelle; ?>
                                                </option>
                                                <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Telephone (Whatsapp)</label>
                                    <input
                                        type="number"
                                        class="form-control form-control-lg"
                                        placeholder="Numéro de Telephone" name="tel" value="<?= $userinfo['tel'] ?>"
                                    />
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Adresse</label>
                                    <input
                                        type="text"
                                        class="form-control form-control-lg"
                                        placeholder="Adresse Complète" name="adresse" value="<?= $userinfo['adresse'] ?>"
                                    />
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Montant($)</label>
                                    <input
                                        type="number"
                                        class="form-control form-control-lg"
                                        placeholder="montant" name="montant" value="<?= $userinfo['montant'] ?>"
                                    />
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Année Scolaire</label>
                                    <input
                                        type="text"
                                        class="form-control form-control-lg"
                                        placeholder="annee_scolaire" name="annee_scolaire" value="<?= $userinfo['annee_scol'] ?>"
                                    />
                                </div>
                                <button class="au-btn au-btn--block au-btn--green m-b-20" type="submit" name="envoie">Edition</button>
                            </form>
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