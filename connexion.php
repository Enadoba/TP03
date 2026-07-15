<?php

$host = "localhost";
$port = "5432";
$dbname = "slam_php";
$user = "postgres";
$password = "root";

try {
	$pdo = new PDO (
		"pgsql:host=$host;port=$port;dbname=$dbname",
		$user,
		$password
	);

	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	die("Erreur de connexion à la base de données : " . $e->getMessage());
}

$sqlVerification = " 
	SELECT id 
	FROM etudiant 
	WHERE email = :email 
"; 

$requeteVerification = $pdo->prepare($sqlVerification); 

$requeteVerification->execute([ 
	"email" => $email 
]); 

$etudiantExistant = $requeteVerification->fetch(); 

if ($etudiantExistant) { 
	$erreurs[] = 
		"Un étudiant possède déjà cette adresse électronique."; 
} 
