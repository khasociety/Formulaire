<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
</head>
<body>
    <section id = "formulaire">
            <h2 id = "tform"></h2>
            <form action="traiterform.php" method="POST" enctype="multipart/form-data">

                <label for="note">Numero:</label>
                <input type="number" id="note" name="note" min = "0" max = "20" step = "0.5" required><br><br>

                <label for="nom">Nom:</label>
                <input type="text" id="nom" name="nom"  required><br><br>
                
                <label for="prenom">Prénom:</label>
                <input type="text" id="prenom" name="prenom" required><br><br>
                
                <label for="date">Date de naissance:</label>
                <input type="date" id="date" name="date" required><br><br>

                <label for="Region">Region:</label>
                <select name="Region" id="Region">
                    <option>Dakar</option>
                    <option>Diourbel</option>
                    <option>Fatick</option>
                    <option>Kafrine</option>
                    <option>Kaolack</option>
                    <option>Kedougou</option>
                    <option>Kolda</option>
                    <option>Louga</option>
                    <option>Matam</option>
                    <option>Saint Louis</option>
                    <option>Sedhiou </option>
                    <option>Tambacounda</option>
                    <option>Thies</option>
                    <option>Ziguinchor</option>
                </select><br><br>
               
                <label for="Sexe">Sexe:</label>
                <label for="Masculin">M:</label>
                 <input type="radio" name="sexe" id="masulin" value="Homme">
                 <label for="Feminin">F:</label>
                 <input type="radio" name="sexe" id="feminin" value="Homme"> <br><br>

                <label for="Langue">Langue parlee(s):</label>
                <input type="checkbox" name="langue[]" value="wolof" ><label>WOlof</label>
                <input type="checkbox" name="langue[]" value="fr"><label>Francais</label>
                <input type="checkbox" name="langue[]" value="englais"><label>Englais</label>
                <br><br>

                <label for="plat">Plat préféré :</label>

                <select name="plat_prefere" id="plat" required>
                    <option value="">-- Choisissez votre plat --</option>
                    <option value="thieboudienne">Thiéboudiène</option>
                    <option value="yassa_poulet">Yassa poulet</option>
                    <option value="yassa_poisson">Yassa poisson</option>
                    <option value="mafe">Mafé</option>
                    <option value="soupe_kandia">Soupe Kandia</option>
                    <option value="domoda">Domoda</option>
                    <option value="ceebu_yapp">Ceebu Yapp</option>
                </select><br><br>C:\xampp\htdocs\test

                <label for="situationMatri">Situation Matrimonial:</label>
                <select name="situationMatri" id="situationMatri">
                    <option >Marie(e)</option>
                    <option >Celibataire</option>
                    <option >Veuf (ve)</option>
                </select><br><br>
                <input type="submit" class = "submit" value="Envoyer 📩">
                <input type="reset" class = "submit" value="Annuler ❌">
            </form>
        </section>
</body>
</html>