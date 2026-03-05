<?php
require_once('../model/imprime-code.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Historique Paiements</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
@page {
    size: A4;
    margin: 20px;
}
body { font-family: Arial, sans-serif; }
#print-btn { display: none; }
.container { margin-top: 50px; }
h3, h5 { text-align: center; font-weight: bold; margin-bottom: 20px; }
.table thead { background-color: #007bff; color: white; }
.table tfoot { background-color: #000; color: white; font-weight: bold; text-align: center; }
.table-striped tbody tr:nth-of-type(odd) { background-color: #f2f2f2; }
</style>
</head>
<body>

<div class="container">
    <h3>COLLEGE MAMA WA BOBOTO</h3>
    <h5>Historique de paiements des frais scolaires de <strong><?= htmlspecialchars($_GET['id']); ?></strong></h5>

    <div class="table-responsive mt-4">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>MONTANT A PAYER</th>
                    <th>MONTANT PAYÉ</th>
                    <th>DATE PAIEMENT</th>
                </tr>
            </thead>
            <tbody>
                <?php $c = 1; while ($et = $resultat->fetch()): ?>
                <tr>
                    <td><?= $c ?></td>
                    <td><?= htmlspecialchars($et['montant_a_payer']) ?>$</td>
                    <td><?= htmlspecialchars($et['montant_payer']) ?>$</td>
                    <td><?= htmlspecialchars($et['date_paiement']) ?></td>
                </tr>
                <?php $c++; endwhile; ?>
            </tbody>
           
        </table>
    </div>

    <div class="text-center mt-4">
        <button id="print-btn" class="btn btn-info" onclick="window.print()">
            <i class="fas fa-print"></i> Imprimer
        </button>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
