<?php 
function recupererTousLesEtudiants(PDO $pdo): array 
{ 
    $sql = " 
        SELECT * 
        FROM etudiant 
        ORDER BY nom, prenom 
    "; 

    $requete = $pdo->query($sql); 
    
    return $requete->fetchAll(PDO::FETCH_ASSOC); 
}