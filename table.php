<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table</title>
    <style>
        table{
            border-collapse: collapse;
            border: solid 2px;
            margin: auto;
        }
    </style>
</head>
<body>
    <div>
        <table>
                <thead>
                    <tr>
                        <th>Table de multiplication</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (isset($_GET["number"])){

                        $num = $_GET["number"];
                        for ($i = 1; $i <= 10; $i++) {  
                                    
                                    echo "<tr>";
                                    echo "<td>   $num * $i = " .$i * $num . "</td>";
                                    echo "</tr>";
                                    }
                                }
                    ?>
                <
            </tbody>
            </table>
    </div>
</body>
</html>