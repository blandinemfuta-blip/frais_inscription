<?php 
session_start();
require_once('../bdd/connexion.php');
require_once('../model/select-eleve.php');

// Total prévu (table eleve)
$totalPrevu = $pdo->query("SELECT SUM(montant) AS total FROM eleve")->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Total réel encaissé (table paiement)
$totalReel = $pdo->query("SELECT SUM(montant_payer) AS total FROM paiement")->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once('header.php'); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget & Élèves - I.T.P Patio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

    <!-- SIDEBAR -->
    <?php include 'menu.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-8 space-y-10">

        <!-- SECTION BUDGET -->
        <section class="bg-white rounded-xl shadow-md border border-gray-200 p-6">
            <h2 class="text-2xl font-semibold text-gray-700 mb-6">Tableau de bord financier</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Chiffre d'affaire prévu -->
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
                    <h3 class="text-gray-600 font-medium">Chiffre d’affaire prévu</h3>
                    <p class="text-2xl font-bold text-blue-700 mt-1">
                        <?= number_format($totalPrevu, 2, ',', ' ') ?> $
                    </p>
                </div>

                <!-- Chiffre d'affaire réel -->
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
                    <h3 class="text-gray-600 font-medium">Chiffre d’affaire réel</h3>
                    <p class="text-2xl font-bold text-green-700 mt-1">
                        <?= number_format($totalReel, 2, ',', ' ') ?> $
                    </p>
                </div>

                <!-- Différence -->
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-lg">
                    <h3 class="text-gray-600 font-medium">Écart</h3>
                    <p class="text-2xl font-bold text-yellow-700 mt-1">
                        <?= number_format($totalPrevu - $totalReel, 2, ',', ' ') ?> $
                    </p>
                </div>
            </div>

            <!-- Graphique -->
            <div class="mt-8">
                <canvas id="budgetChart" height="100"></canvas>
            </div>
        </section>

        <!-- TABLEAU DES ÉLÈVES -->
      
    </main>

    <script>
    // ======= CHART JS - Budget =======
    const ctx = document.getElementById('budgetChart');
    const budgetChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Prévu', 'Réel'],
            datasets: [{
                label: 'Montant ($)',
                data: [<?= $totalPrevu ?>, <?= $totalReel ?>],
                backgroundColor: ['#3B82F6', '#22C55E'],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Comparatif des Chiffres d’Affaire', font: { size: 18 } }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: Math.ceil(<?= $totalPrevu ?>/5) }
                }
            }
        }
    });
    </script>

    <?php require_once('footer.php'); ?>
</body>
</html>
