<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <style>
        body{
            background:url('./body.png');
            background-size:cover;
            background-repeat:no-repeat;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: black;
            max-width: 100vw;
            padding: 20px;
            font-family: impact;
        }
        
        section{
            display:flex;
            width:400px;
            justify-content:center;
            align-items:center;
            margin:40px auto;
            gap:20px;
            border:1px solid grey;
            background-color:white;
            border-radius:10px;
            padding:20px;
            gap:20px;
        }
        .submit{
            background-color:grey;
            border-radius:10px;
            padding:10px;

        }
        input{
            border-radius:10px;
        }

    </style>
</head>
<body>
    <section id = "formulaire">
        <form action="traitement.php" method="POST">
            <label for="salle">Nom de la salle</label>
            <select name="salle" id="plat" required>
                <option value="RC1">RC1</option>
                <option value="RC2">RC2</option>
                <option value="RC3">RC3</option>
                <option value="RC4">RC4</option>
                <option value="E1">E1</option>
                <option value="E2">E2</option>
                <option value="A3">A3</option>
                <option value="SI">SI</option>
            </select><br><br>
            <label for="capacite"><br>Capacite</label>
            <input type="number" name="capacite" placeholder="Capacite de la salle">
            <br><br>
            <label for="batiment">Batiment:</label>
            <input type="radio" name="batiment" value="NB"><label>NB</label>
            <input type="radio" name="batiment" value="BE"><label>BE</label>
            <input type="radio" name="batiment" value="AM"><label>AM</label>
            <input type="radio" name="batiment" value="BC"><label>BC</label>
            <br>
            <br>
            <label for="machine">Machine:</label>
            <select name="machine" id="machine">
                <option >oui</option>
                <option >non</option>
            </select><br><br>
            <label>Type:</label>
            <label for="type">Cours:</label>
            <input type="checkbox" name="type[]" value="cours">
            <label for="type">Travaux diriges:</label>
            <input type="checkbox" name="type[]" value="td">
            <label for="type">Travaux pratiques:</label>
            <input type="checkbox" name="type[]" value="tp">
            <br>
            <input type="submit" class = "submit" value="Envoyer 📩">
            <input type="reset" class = "submit" value="Annuler ❌">
        </form>
</section>
</body>
</html>