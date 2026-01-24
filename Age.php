<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <?php
         if (isset($_GET["nom"])){
            $nom = $_GET["nom"];
            $prenom = $_GET["prenom"];
            $age = $_GET["age"];
            if ($age > 3 && $age < 150){
            $age_r = 60 - $age;
            echo "<p>Bonjour Mr $prenom $nom  il vous reste $age_r pour avoir 60 ans </p>";
            }
         }
        ?>
    </div>
</body>
</html>