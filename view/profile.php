<?php  
    session_start();
    require_once('../bdd/connexion.php');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <?php require_once('header.php'); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - I.T.P Patio</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex">

    <!-- SIDEBAR -->
<?php
    include 'menu.php';
?>
    <!-- MAIN CONTENT -->
    <main class="flex-1 p-8">
        <!-- HEADER -->
        <header class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Bienvenue, 
                <span class="text-blue-700">
                    <?php echo htmlspecialchars($_SESSION['nom_utilisateur']); ?>
                </span>
            </h1>
            <a href="logout.php" class="text-sm text-red-500 hover:text-red-700 transition">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </header>

        <!-- STATISTIQUES -->
        <?php
            $totalEleves = $pdo->query('SELECT COUNT(*) FROM eleve')->fetchColumn();
            $elevesEnOrdre = $pdo->query('SELECT COUNT(*) FROM eleve WHERE montant_net=0')->fetchColumn();
            $elevesPasEnOrdre = $pdo->query('SELECT COUNT(*) FROM eleve WHERE montant_net>0')->fetchColumn();
            $elevesPriseEnCharge = $pdo->query("SELECT COUNT(*) FROM eleve WHERE type_eleve='Prise en charge'")->fetchColumn();
            $elevesNormal = $pdo->query("SELECT COUNT(*) FROM eleve WHERE type_eleve='Normal'")->fetchColumn();
        ?>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
            <div class="bg-blue-600 text-white rounded-xl shadow-md p-6 text-center">
                <i class="fas fa-users fa-2x mb-2"></i>
                <h2 class="text-3xl font-bold"><?php echo $totalEleves; ?></h2>
                <p>Total Élèves</p>
            </div>

            <div class="bg-green-600 text-white rounded-xl shadow-md p-6 text-center">
                <i class="fas fa-check-circle fa-2x mb-2"></i>
                <h2 class="text-3xl font-bold"><?php echo $elevesEnOrdre; ?></h2>
                <p>Élèves en ordre</p>
            </div>

            <div class="bg-yellow-500 text-white rounded-xl shadow-md p-6 text-center">
                <i class="fas fa-exclamation-circle fa-2x mb-2"></i>
                <h2 class="text-3xl font-bold"><?php echo $elevesPasEnOrdre; ?></h2>
                <p>Pas en ordre</p>
            </div>

        </section>

        <!-- CONTENU SUPPLÉMENTAIRE -->
       
    </main>

    <?php require_once('footer.php'); ?>
</body>
</html>
