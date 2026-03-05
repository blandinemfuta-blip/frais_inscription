<?php 
session_start();
require_once('../bdd/connexion.php');
require_once('../model/insert-eleve.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php require_once("header.php") ?>
    <style>
        /* Style des boutons radio */
        .radio-group {
            display: flex;
            gap: 30px; /* espace entre options */
            align-items: center;
            margin-top: 5px;
        }
        .radio-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            cursor: pointer;
        }
        .radio-item input[type="radio"] {
            accent-color: #28a745; /* Vert pour correspondre au bouton Ajouter */
            width: 18px;
            height: 18px;
        }
    </style>
</head>

<body class="animsition">
    <div class="page-wrapper">
        <div class="container">
            <div class="login-wrap">
                <div class="login-content">
                    <div class="login-logo">
                        <h3>AJOUT ÉLÈVE</h3>
                    </div>
                    <div class="login-form">
                        <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul>
                                <?php foreach($errors as $error):?>
                                    <li><?= $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label class="control-label">Code</label>
                                <input type="text" class="form-control form-control-lg" placeholder="Code Élève" name="code_eleve" />
                            </div>
                            <div class="form-group">
                                <label class="control-label">Nom</label>
                                <input type="text" class="form-control form-control-lg" placeholder="Nom de l'élève" name="nom" required />
                            </div>
                            <div class="form-group">
                                <label class="control-label">Post-Nom</label>
                                <input type="text" class="form-control form-control-lg" placeholder="Post-Nom de l'élève" name="postnom" required />
                            </div>
                            <div class="form-group">
                                <label class="control-label">Prénom</label>
                                <input type="text" class="form-control form-control-lg" placeholder="Prénom de l'élève" name="prenom" required />
                            </div>
                            <div class="form-group">
                                <label class="control-label">Sexe</label>
                                <select name="sexe" class="form-control" required>
                                    <option value="M">M</option>
                                    <option value="F">F</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Classe</label>
                                <select name="classe" class="form-control">
                                    <option disabled selected>Choisissez une rubrique</option>
                                    <?php
                                        $ps=$pdo->prepare("SELECT * FROM classe");
                                        $ps->execute();
                                        while ($s=$ps->fetch(PDO::FETCH_OBJ)) {
                                            echo "<option>$s->libelle</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Option</label>
                                <select name="option" class="form-control">
                                    <option disabled selected>Choisissez une rubrique</option>
                                    <?php
                                        $ps=$pdo->prepare("SELECT * FROM option");
                                        $ps->execute();
                                        while ($s=$ps->fetch(PDO::FETCH_OBJ)) {
                                            echo "<option>$s->libelle</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Téléphone</label>
                                <input type="number" class="form-control form-control-lg" placeholder="Numéro de téléphone" name="tel" required />
                            </div>
                            <div class="form-group">
                                <label class="control-label">Adresse</label>
                                <input type="text" class="form-control form-control-lg" placeholder="Adresse complète" name="adresse" required />
                            </div>
                            <!-- Montant à payer -->
                            <div class="form-group">
                                <label class="control-label">Montant à payer ($)</label>
                                <input type="number" class="form-control form-control-lg" placeholder="Montant total" name="montant" required />
                            </div>
                            <!-- Année scolaire -->
                            <div class="form-group">
                                <label class="control-label">Année scolaire</label>
                                <select name="annee_scolaire" class="form-control" required>
                                    <option value="2022-2023">2022-2023</option>
                                    <option value="2023-2024">2023-2024</option>
                                    <option value="2024-2025">2024-2025</option>
                                    <option value="2025-2026">2025-2026</option>
                                    <option value="2026-2027">2026-2027</option>
                                </select>
                            </div>

                            <button class="au-btn au-btn--block au-btn--green m-b-20" type="submit" name="envoie">Ajouter</button>
                        </form>

                        <?php if(isset($erreur)) echo "<font color='red'>".$erreur."</font>"; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php require_once('footer.php'); ?>
</body>
</html>
