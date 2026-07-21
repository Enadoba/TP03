<?php 

require_once "../config/connexion.php"; 

$sql = "SELECT id, nom, prenom, age, email, classe, statut_stage, date_creation
	FROM etudiant 
	ORDER BY nom, prenom"; 

$requete = $pdo->query($sql);

$etudiants = $requete->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<title>Liste des étudiants</title>
</head>
<body>

	<h1>Liste des étudiants enregistrés</h1>

	<p><a href="index.php">Ajouter un étudiant</a></p>

	<input 
		type="search" 
		id="rechercheAjax" 
		placeholder="Recherche instantanée"
	>

	<div id="resultatsAjax"></div>


	<table border="1" cellpadding="8">
		<tr>
			<th>ID</th>
			<th>Nom</th>
			<th>Prénom</th>
			<th>Âge</th>
			<th>Email</th>
			<th>Classe</th>
			<th>Statut Stage</th>
			<th>Date création</th>
		</tr>

		<form method="GET" action="../public/recherche.php">
			<label for="q">Rechercher :</label>

			<input
				type="search"
				id="q"
				name="q"
				placeholder="Nom, prénom ou classe"
			>

			<button type="submit">Rechercher</button>
		</form>

		<?php foreach ($etudiants as $etudiant) { $classeStatut = match ($etudiant["statut_stage"]) {
        			"Stage trouvé" => "statut-ok",
        			"Entretien obtenu" => "statut-entretien",
        			"Candidature envoyée" => "statut-candidature",
        			default => "statut-attente"
			};
		?>
			<tr id="etudiant-<?= (int) $etudiant["id"] ?>">
				<td><?php echo htmlspecialchars($etudiant["id"]);?></td>
				<td><?php echo htmlspecialchars($etudiant["nom"]);?></td>
				<td><?php echo htmlspecialchars($etudiant["prenom"]); ?></td>
				<td><?php echo htmlspecialchars($etudiant["age"]);?></td>
				<td><?php echo htmlspecialchars($etudiant["email"]); ?></td>
				<td><?php echo htmlspecialchars($etudiant["classe"]); ?></td>
				<td><?php echo htmlspecialchars($etudiant["statut_stage"]); ?></td>
				<td><?php echo htmlspecialchars($etudiant["date_creation"]); ?></td>

			</tr>
		<?php } ?>

		<button type="button" class="btn-supprimer" data-id="<?= (int) $etudiant["id"] ?>"> Supprimer </button>

	</table>

	<div id="message"></div>

</body>
</html>

<script src="../public/assets/js/liste.js"></script>
<script src="../public/assets/js/recherche.js"></script>
