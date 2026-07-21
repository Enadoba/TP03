const champ = document.querySelector("#rechercheAjax");
const zone = document.querySelector("#resultatsAjax");

champ.addEventListener("input", async () => {
    const valeur = champ.value.trim();

    const reponse = await fetch(
        `recherche_ajax.php?q=${encodeURIComponent(valeur)}`
    );
    
    const etudiants = await reponse.json();

    if (!etudiants.length) {
        zone.innerHTML = "<p>Aucun résultat</p>";
        return;
    }

    zone.innerHTML = etudiants.map((etudiant) => `
        <div class="etudiant">
            <table border="1" cellpadding="8">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Classe</th>
                    <th>Statut Stage</th>
                </tr>
                
                <tr>
                    <td>${etudiant.id}</td>
                    <td>${etudiant.nom}</td>
                    <td>${etudiant.prenom}</td>
                    <td>${etudiant.classe}</td>
                    <td>${etudiant.statut_stage}</td>
                </tr>
            </table>
        </div>
    `).join("");

});