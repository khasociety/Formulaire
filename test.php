<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>test1</title>
    <style>
    </style>
</head>
<body>
    <h1>Calculatrice</h1>
    <div>
        <h2>Exo1</h2>
        <section>
            <?php
              $pi = 3.14;
              $r  = 5;
              $s = $r * $r * $pi;
              $p = 2 * $pi * $r;
              $d = $r / 2;

              echo "Le cercle a pour surface : $s <br/>";
              echo "Le cercle a pour perimetre : $p <br/>";
              echo "Le cercle a pour dimetre : $d <br/>";
              ?>
        </section>
        <h2>Exo2</h2>
        <section>
            <?php
             function estpremier($n){
                if ( $n <= 1){

                    return false;
                }
                for ($i = 2; $i <= sqrt($n); $i++){
                    if ($n % $i == 0){
                        return false;
                    }
                }
                return true;
             }
            ?>
            <table>
                <thead>
                    <tr>
                        <th>Liste des nombres premiers entre 1 et 30</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    for ($num = 1; $num <= 30; $num++) {
                        if (estpremier($num)) {
                        echo "<tr>";
                        echo "<td>" . $num . "</td>";
                        echo "</tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>  
        </section>
        <h2>Exo3</h2>
        <section>
            <?php
            $classe = [
                "Non" => "licence 1 informatique",
                "Effectif" => 60,
                "Responsable" => "Abadallah Diallo"
            ];
            // Affichage des informations de la classe
            foreach ($classe as $key => $value) {
                echo "<p>" . $key. ":" . $value. "</p>";
            }
            ?>
            // modification de l'effectif
            <?php
            $classe["Effectif"] = 65;
            echo "<p>Effectif modifié : " . $classe["Effectif"] . "</p>";
            ?>
        </section>
    </div>
    <div>
        <?php
         if (isset($_GET["nom"])){
            $nom = $_GET["nom"];
            echo "<p>Bonjour Mr $nom </p>";
         }
        ?>
    </div>
</body>
</html>