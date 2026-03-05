<?php
session_start();
require_once '../bdd/connexion.php';

// Récupération des filtres depuis GET
$type = isset($_GET['type']) ? $_GET['type'] : '';
$classe = isset($_GET['classe']) ? $_GET['classe'] : '';
$option = isset($_GET['option']) ? $_GET['option'] : '';
$annee = isset($_GET['annee']) ? $_GET['annee'] : '';

// Vérifier type
if (!$type) {
    die("Veuillez sélectionner un type d'élève pour l'impression.");
}

// Construction dynamique de la requête
$query = "SELECT * FROM eleve WHERE type_eleve = :type";
$params = ['type' => $type];

if ($classe) { $query .= " AND classe = :classe"; $params['classe'] = $classe; }
if ($option) { $query .= " AND `option` = :option"; $params['option'] = $option; }
if ($annee) { $query .= " AND annee_scol = :annee"; $params['annee'] = $annee; }

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$eleves = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Total montant filtré
$totalMontantQuery = "SELECT SUM(montant) AS prix_total FROM eleve WHERE type_eleve = :type";
if ($classe) { $totalMontantQuery .= " AND classe = :classe"; }
if ($option) { $totalMontantQuery .= " AND `option` = :option"; }
if ($annee) { $totalMontantQuery .= " AND annee_scol = :annee"; }
$totalMontantStmt = $pdo->prepare($totalMontantQuery);
$totalMontantStmt->execute($params);
$totalMontant = $totalMontantStmt->fetch()['prix_total'];

// Total d'élèves filtré
$totalEleves = count($eleves);

// Statistiques globales
$totalPriseEnCharge = $pdo->query("SELECT COUNT(*) FROM eleve WHERE type_eleve='Prise en charge'")->fetchColumn();
$totalNormal = $pdo->query("SELECT COUNT(*) FROM eleve WHERE type_eleve='Normal'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Impression des élèves</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
@media print { 
    #print-btn, #filter-form { display: none; } 
    body { margin: 20px; } 
}
.container { margin-top: 50px; }
.table thead { background-color: #007bff; color: white; }
.table tfoot { background-color: black; color: white; font-weight: bold; text-align: center; }
h3, h5 { text-align: center; font-weight: bold; }
.stats { margin-bottom: 20px; }
.stats .card { text-align: center; padding: 15px; font-size: 16px; }
</style>
</head>
<body>
<div class="container">
    <h3>COLLEGE MAMA WA BOBOTO</h3>
    <h5>Liste des élèves (<?= htmlspecialchars($type) ?>)</h5>

    <!-- Formulaire de filtrage -->
    <form id="filter-form" method="get" class="row g-3 my-3">
        <input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">
        <div class="col-md-3">
            <input type="text" name="annee" class="form-control" placeholder="Année scolaire" value="<?= htmlspecialchars($annee) ?>">
        </div>
        <div class="col-md-3">
            <input type="text" name="classe" class="form-control" placeholder="Classe" value="<?= htmlspecialchars($classe) ?>">
        </div>
        <div class="col-md-3">
            <input type="text" name="option" class="form-control" placeholder="Option" value="<?= htmlspecialchars($option) ?>">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">Filtrer</button>
        </div>
    </form>

    <div class="stats row my-4">
        <div class="col-md-4">
            <div class="card bg-success text-white">Total Élèves: <?= $totalEleves ?></div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white">Prise en charge: <?= $totalPriseEnCharge ?></div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark">Normal: <?= $totalNormal ?></div>
        </div>
    </div>

    <button id="print-btn" class="btn btn-info mb-3" onclick="window.print()"><i class="fas fa-print"></i> Imprimer</button>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>CODE</th>
                    <th>NOM COMPLET</th>
                    <th>SEXE</th>
                    <th>CLASSE</th>
                    <th>OPTION</th>
                    <th>NUMERO WHATSAPP</th>
                    <th>ADRESSE</th>
                    <th>TYPE ELEVE</th>
                    <th>MONTANT A PAYER</th>
                    <th>ANNEE SCOLAIRE</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($eleves as $et): ?>
                <tr>
                    <td><?= htmlspecialchars($et['code_eleve']) ?></td>
                    <td><?= htmlspecialchars($et['nom'] . " " . $et['postnom'] . " " . $et['prenom']) ?></td>
                    <td><?= htmlspecialchars($et['sexe']) ?></td>
                    <td><?= htmlspecialchars($et['classe']) ?></td>
                    <td><?= htmlspecialchars($et['option']) ?></td>
                    <td><?= htmlspecialchars($et['tel']) ?></td>
                    <td><?= htmlspecialchars($et['adresse']) ?></td>
                    <td><?= htmlspecialchars($et['type_eleve']) ?></td>
                    <td><?= htmlspecialchars($et['montant']) ?>$</td>
                    <td><?= htmlspecialchars($et['annee_scol']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="8">Total Montant à Payer</td>
                    <td colspan="2"><?= $totalMontant ?>$</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
