<?php

require_once "../config/connexion.php";

$recherche = trim($_GET["q"] ?? "");

$resultats = [];

if ($recherche !== "") {
	$sql = "
		SELECT id, nom, prenom, classe, statut_stage, email
		FROM etudiant
		WHERE nom ILIKE :recherche
			OR prenom ILIKE :recherche
			OR classe ILIKE :recherche
		ORDER BY nom, prenom
		";

		$requete = $pdo->prepare($sql);

		$requete->execute([
			"recherche" => "%" . $recherche . "%"
		]);

		$resultats = $requete->fetchAll(PDO::FETCH_ASSOC);
}
?>

<?php if (!empty($resultats)) { ?>
	<p><a href="../views/liste.php">Retour</a></p>

    	<table border="1" cellpadding="8">
        <tr>
        	<th>Nom</th>
            	<th>Prénom</th>
            	<th>Classe</th>
            	<th>Statut</th>
            	<th>Email</th>
        </tr>

        <?php foreach ($resultats as $etudiant) { ?>
            	<tr>
	                <td><?= htmlspecialchars($etudiant["nom"]) ?></td>
	                <td><?= htmlspecialchars($etudiant["prenom"]) ?></td>
	                <td><?= htmlspecialchars($etudiant["classe"]) ?></td>
	                <td><?= htmlspecialchars($etudiant["statut_stage"]) ?></td>
	                <td><?= htmlspecialchars($etudiant["email"]) ?></td>
            	</tr>
        <?php } ?>
	</table>

<?php } else { ?>
    <p>Aucun résultat trouvé.</p>
<?php } ?>
