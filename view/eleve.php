<?php 
    session_start();
    require_once('../bdd/connexion.php');
    require_once('../model/select-eleve.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once('header.php'); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Élèves - I.T.P Patio</title>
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
                <input type="text" name="motcle" placeholder="Code élève" value="<?= htmlspecialchars($mc ?? '') ?>"
                    class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" name="search" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Rechercher
                </button>
            </form>
            <div class="flex gap-2">
                <a href="ajout-eleve.php" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <i class="zmdi zmdi-plus"></i> Ajouter
                </a>
                <button data-modal-target="printModal" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="zmdi zmdi-print"></i> Imprimer
                </button>
            </div>
        </div>

        <!-- TABLEAU -->
        <div class="overflow-x-auto bg-white rounded-xl shadow-md border border-gray-200">
            <table class="min-w-full text-sm text-left text-gray-700">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-3 py-2">CODE</th>
                        <th class="px-3 py-2">NOM COMPLET</th>
                        <th class="px-3 py-2">SEXE</th>
                        <th class="px-3 py-2">CLASSE</th>
                        <th class="px-3 py-2">OPTION</th>
                        <th class="px-3 py-2">TEL TUTEUR</th>
                        <th class="px-3 py-2">ADRESSE</th>
                        <th class="px-3 py-2">MONTANT</th>
                        <th class="px-3 py-2">ANNEE</th>
                        <th class="px-3 py-2">ACTIONS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                <?php
$totalMontant = $pdo->query("SELECT SUM(montant) AS total FROM eleve")->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
?>
                    <?php while($et = $ps->fetch()): ?>
                    <tr class="hover:bg-gray-100">
                        <td class="px-3 py-2"><?= $et['code_eleve'] ?></td>
                        <td class="px-3 py-2"><?= $et['nom']." ".$et['postnom']." ".$et['prenom'] ?></td>
                        <td class="px-3 py-2"><?= $et['sexe'] ?></td>
                        <td class="px-3 py-2"><?= $et['classe'] ?></td>
                        <td class="px-3 py-2"><?= $et['option'] ?></td>
                        <td class="px-3 py-2">
                            <a href="https://api.whatsapp.com/send?phone=+<?= $et['tel'] ?>&text=Bonjour..." target="_blank" class="text-blue-600 hover:underline">
                                <?= $et['tel'] ?>
                            </a>
                        </td>
                        <td class="px-3 py-2"><?= $et['adresse'] ?></td>
                        <td class="px-3 py-2"><?= ($et['montant']==0) ? "<span class='text-green-600 font-semibold'>En Ordre</span>" : $et['montant']."$" ?></td>
                        <td class="px-3 py-2"><?= $et['annee_scol'] ?></td>
                        <td class="px-3 py-2 flex gap-1">
                            <a onclick="return confirm('Etes-vous sûre...?');" href="../model/supprimer-eleve.php?id=<?= $et['code_eleve'] ?>" class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700">Sup</a>
                            <a href="./editer-eleve.php?id=<?= $et['code_eleve'] ?>" class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700"><i class="zmdi zmdi-edit"></i></a>
                            
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot class="bg-gray-100 font-semibold text-gray-800">
    <tr>
        <td colspan="2" class="px-3 py-3 text-right">Total général($) :</td>
        <td class="px-3 py-3 text-blue-700 text-lg">
            <?= number_format($totalMontant, 2, ',', ' ') ?> 
        </td>
        <td colspan="2"></td>
    </tr>
</tfoot>

            </table>
        </div>
    </main>

    <!-- MODAL IMPRESSION -->
    <div id="printModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-lg shadow-lg w-96 p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-bold">Imprimer les élèves</h2>
                <button onclick="document.getElementById('printModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-800">&times;</button>
            </div>
            <p class="mb-4">Choisissez le type d'élève :</p>
            <div class="flex flex-col gap-2">
                <button onclick="window.location='print-eleve.php?type=Prise en charge'" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Prise en charge</button>
                <button onclick="window.location='print-eleve.php?type=Normal'" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">Normal</button>
            </div>
        </div>
    </div>

    <script>
        // Ouverture du modal
        document.querySelectorAll('[data-modal-target]').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('printModal').classList.remove('hidden');
            });
        });
    </script>

    <?php require_once('footer.php'); ?>
</body>
</html>
