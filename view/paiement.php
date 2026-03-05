<?php 
    session_start();
    require_once('../bdd/connexion.php');
    require_once('../model/select-paiement.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once('header.php'); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Paiements - I.T.P Patio</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex">

    <!-- SIDEBAR -->
    <?php
        include 'menu.php';
    ?>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-8">

        <!-- HEADER + RECHERCHE -->
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
            <form action="" method="GET" class="flex gap-2 w-full md:w-auto">
                <input type="text" name="motcle" placeholder="Code élève"
                    value="<?= htmlspecialchars($mc ?? '') ?>"
                    class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" name="search"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Rechercher
                </button>
            </form>

            <div class="flex gap-2">
                <a href="add-paiement.php"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <i class="zmdi zmdi-plus"></i> Ajouter
                </a>
                <a href="imprimer-paiement.php"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="zmdi zmdi-print"></i> Imprimer
                </a>
            </div>
        </div>

        <!-- TABLEAU -->
        <div class="overflow-x-auto bg-white rounded-xl shadow-md border border-gray-200">
            <table class="min-w-full text-sm text-left text-gray-700">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-3 py-2">#</th>
                        <th class="px-3 py-2">CODE ÉLÈVE</th>
                        <th class="px-3 py-2">MONTANT À PAYER</th>
                        <th class="px-3 py-2">MONTANT PAYÉ</th>
                        <th class="px-3 py-2">DATE DE PAIEMENT</th>
                        <th class="px-3 py-2 text-center">ACTIONS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php while($et = $ps->fetch()): ?>
                    <tr class="hover:bg-gray-100">
                        <td class="px-3 py-2"><?= $c ?></td>
                        <td class="px-3 py-2"><?= $et['code_eleve'] ?></td>
                        <td class="px-3 py-2">
                            <?= ($et['montant_a_payer'] == 0) 
                                ? "<span class='text-green-600 font-semibold'>En Ordre</span>" 
                                : $et['montant_a_payer']."$" ?>
                        </td>
                        <td class="px-3 py-2 font-semibold"><?= $et['montant_payer'] ?>$</td>
                        <td class="px-3 py-2"><?= $et['date_paiement'] ?></td>
                        <td class="px-3 py-2 text-center">
                            <a onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce paiement ?');"
                                href="../model/supprimer-paiement.php?id=<?= $et['id'] ?>"
                                class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">Sup</a>
                        </td>
                    </tr>
                    <?php $c++; endwhile; ?>
                </tbody>
                <tfoot class="bg-gray-800 text-white">
                    <tr>
                        <th colspan="6" class="text-center py-2">
                            Total Montant Payé : 
                            <span class="font-semibold text-yellow-300"><?= $nblmd ?>$</span>
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </main>

    <?php require_once('footer.php'); ?>
</body>
</html>
