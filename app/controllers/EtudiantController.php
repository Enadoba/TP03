require_once "../config/database.php"; 
require_once "../app/models/EtudiantModel.php"; 
$etudiants = recupererTousLesEtudiants($pdo); 
require_once "../views/liste_etudiants.php"; 