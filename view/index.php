<?php
    session_start();
    require_once('../bdd/connexion.php');
    require_once('../model/select-agent.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once("header.php") ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentification - I.T.P Patio</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-100 via-white to-blue-50 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-white shadow-2xl rounded-2xl p-8 border border-gray-200">
        <div class="text-center mb-6">
            <h3 class="text-2xl font-bold text-blue-700">AUTHENTIFICATION</h3>
            <p class="text-gray-500 mt-1 text-sm">I.T.P PATIO</p>
        </div>

        <form action="" method="post" class="space-y-5">
            <div>
                <label class="block text-gray-700 font-medium mb-1">Nom utilisateur</label>
                <input 
                    type="text" 
                    name="username" 
                    placeholder="Entrez votre nom d'utilisateur"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Mot de passe</label>
                <input 
                    type="password" 
                    name="password" 
                    placeholder="Entrez votre mot de passe"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <button 
                type="submit" 
                name="envoie"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition duration-200"
            >
                Se Connecter
            </button>
        </form>

        <?php if (isset($erreur)): ?>
            <div class="mt-4 text-center">
                <p class="text-red-500 text-sm font-medium">
                    <?= htmlspecialchars($erreur) ?>
                </p>
            </div>
        <?php endif; ?>

        <div class="mt-6 text-center text-gray-500 text-xs">
            &copy; <?= date('Y') ?> I.T.P PATIO — Tous droits réservés.
        </div>
    </div>

    <?php require_once('footer.php'); ?>
</body>
</html>
