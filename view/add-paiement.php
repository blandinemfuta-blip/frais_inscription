<?php 
session_start();
require_once('../bdd/connexion.php');
require_once('../model/insert-paiement.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once("header.php") ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout Paiement</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-100 via-gray-200 to-gray-300 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-2xl rounded-2xl w-full max-w-md p-8 space-y-6">
        <div class="text-center">
            <h3 class="text-2xl font-bold text-gray-800">💰 Ajout d’un Paiement</h3>
            <p class="text-gray-500 text-sm mt-1">Remplissez le formulaire ci-dessous</p>
        </div>

        <form action="" method="post" class="space-y-4">
            <!-- Code Élève -->
            <div>
                <label for="code_eleve" class="block text-gray-700 font-medium mb-1">Code Élève</label>
                <select 
                    name="code_eleve" 
                    id="code_eleve" 
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option disabled selected>Choisissez un élève</option>
                    <?php
                    $ps = $pdo->prepare("SELECT * FROM eleve");
                    $ps->execute();
                    while ($s = $ps->fetch(PDO::FETCH_OBJ)) {
                        echo "<option value='{$s->code_eleve}'>";
                        echo "{$s->code_eleve} - {$s->nom} {$s->postnom} ({$s->montant}$)";
                        echo "</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Montant -->
            <div>
                <label for="montant_payer" class="block text-gray-700 font-medium mb-1">Montant à Payer ($)</label>
                <input 
                    type="number" 
                    name="montant_payer" 
                    id="montant_payer"
                    placeholder="Entrez le montant"
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                />
            </div>

            <!-- Bouton -->
            <button 
                type="submit" 
                name="envoie"
                class="w-full bg-indigo-600 text-white font-semibold py-2 rounded-lg hover:bg-indigo-700 transition duration-200"
            >
                Ajouter le Paiement
            </button>
        </form>

        <!-- Lien retour -->
        <div class="text-center mt-4">
            <a href="paiement.php" class="text-indigo-600 hover:underline text-sm">← Retour à la liste des paiements</a>
        </div>

        <!-- Message d'erreur -->
        <?php if(isset($erreur)): ?>
            <div class="text-center text-red-500 font-semibold mt-3">
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>
    </div>

    <?php require_once('footer.php'); ?>
</body>
</html>
