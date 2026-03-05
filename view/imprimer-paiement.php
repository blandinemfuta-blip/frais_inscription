<?php
	session_start();
	require_once('../model/imprime-paiement.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Historique des paiements - ITP Patio</title>
	<script src="https://cdn.tailwindcss.com"></script>
	<style>
		@page {
			size: A4;
			margin: 20mm;
		}
		@media print {
			#print-btn {
				display: none;
			}
			body {
				background: white;
			}
			table {
				page-break-inside: avoid;
			}
		}
	</style>
</head>

<body class="bg-gray-100 text-gray-900 font-sans p-6">

	<!-- Bouton Impression -->
	<div class="flex justify-end mb-4">
		<button id="print-btn" onclick="window.print()" 
			class="px-5 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
			🖨️ Imprimer
		</button>
	</div>

	<!-- En-tête -->
	<div class="text-center border-b border-gray-300 pb-4 mb-6">
		<h1 class="text-2xl font-bold text-blue-700 uppercase tracking-widest">Institut Technique Professionnel Patio</h1>
		<p class="text-gray-600 mt-1 text-sm">Historique des paiements scolaires</p>
	</div>

	<!-- Tableau des paiements -->
	<div class="bg-white shadow-md rounded-xl overflow-hidden">
		<table class="w-full text-sm border-collapse">
			<thead class="bg-blue-600 text-white">
				<tr>
					<th class="px-4 py-2 text-left">#</th>
					<th class="px-4 py-2 text-left">Code Élève</th>
					<th class="px-4 py-2 text-left">Montant à Payer ($)</th>
					<th class="px-4 py-2 text-left">Montant Payé ($)</th>
					<th class="px-4 py-2 text-left">Date Paiement</th>
				</tr>
			</thead>
			<tbody>
				<?php $c = 1; while ($et = $resultat->fetch()): ?>
					<tr class="odd:bg-gray-50 hover:bg-gray-100">
						<td class="px-4 py-2"><?= $c++; ?></td>
						<td class="px-4 py-2 font-semibold"><?= htmlspecialchars($et['code_eleve']); ?></td>
						<td class="px-4 py-2"><?= number_format($et['montant_a_payer'], 2, ',', ' '); ?></td>
						<td class="px-4 py-2 text-green-600 font-semibold"><?= number_format($et['montant_payer'], 2, ',', ' '); ?></td>
						<td class="px-4 py-2"><?= date('d/m/Y', strtotime($et['date_paiement'])); ?></td>
					</tr>
				<?php endwhile; ?>
			</tbody>
			<tfoot class="bg-gray-800 text-white font-semibold">
				<tr>
					<td colspan="5" class="px-4 py-3 text-center">
						Total Montant Payé : <?= number_format($nblmd, 2, ',', ' '); ?> $
					</td>
				</tr>
			</tfoot>
		</table>
	</div>

	<!-- Pied de page -->
	<div class="mt-8 text-center text-gray-600 text-xs border-t border-gray-300 pt-3">
		<p>Document généré automatiquement par le système de gestion scolaire ITP Patio</p>
		<p>© <?= date('Y'); ?> - Tous droits réservés</p>
	</div>

</body>
</html>
