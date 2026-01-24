<?php
   $ext_ok=['jpg','png','jpeg'];
   $chemin="";
   if(isset($_POST['nom'], $_POST['prenom'], $_POST['note'], $_POST['date'], $_POST['Region'], $_POST['sexe'], $_POST['langue'], $_POST['situationMatri'], $_POST['plat_prefere'],$_FILES['photo'])){
    echo "<h1>les informations saisies sont: "."<br>";
    echo "Nom: ".$_POST['nom']."<br>";
    echo "Prenom: ".$_POST['prenom']."<br>";
    echo "Note: ".$_POST['note']."<br>";
    echo "Date de naissance: ".$_POST['date']."<br>";
    echo "Region: ".$_POST['Region']."<br>";
    // echo "Sexe: ".$_POST['sexe']."<br>";
    if ($_POST['sexe']="Homme"){
        echo "Sexe :Homme"."<br>";
    }
    else{
        echo "Sexe :Femme"."<br>";
    }    
    echo "Langue: ";
   
    $tab=$_POST['langue'];
    foreach($tab as $aff){
        echo $aff;
        echo "<br>";
    }
    echo "<br>";
    
    echo "Situation Matrioniale: ".$_POST['situationMatri']."<br>";
    echo "Plat prefere: ".$_POST['plat_prefere']."<br>";
    if($_FILES['photo']['error']==0){
        echo "Le nom de votre photo de profil temporaire dans le serveur est :".$_FILES['photo']['tmp_name'];
        echo "<br>";
        echo "Le nom de votre photo de profil  dans  est :".$_FILES['photo']['name'];
        echo"<br>La taille du fichier est :".$_FILES['photo']['size']."octets";
        // $chemin="photos/".$_FILES['photo']['name'];
        // $tmpPhoto = $_FILES['photo']['tmp_name'];
        // if (move_uploaded_file($tmpPhoto, $chemin)){
        //     echo "VOtre photo de profil"."<br>";
        //     echo "<img src='$chemin'>";

        // }
        // else{
        //     echo "LE fichier n'a pas pu etre transfere";
        // }
         function move_file($sourceFile, $destPath, $destName){
            if (!(is_dir($destPath))){
            mkdir($destPath);
            }
            
            $dhc=date("dmY_His",time());
            $destName=$dhc."_".$destName;
            $dest = "$destPath/$destName";
            
            if(move_uploaded_file($sourceFile ,$dest)){
                return $dest;
            }
        }
        //pour valider ou non l'extension du fichier
        function valid_extension($file_name, $ext_ok){

            $file_ext = strtolower( substr(strrchr($file_name, '.') ,1) );
            if ( in_array($file_ext, $ext_ok) ){
                return true;
            }
            else{
                return false;
            }
        }
        if(valid_extension($_FILES['photo']['name'],$ext_ok)){
            echo "image enregistre";
            $chemin=move_file($_FILES['photo']['tmp_name'],"photos",$_FILES['photo']['name']);
            echo "<img src='$chemin'>";

        }
        
    }
   }
   else{
    echo "Toutes les informations ne sont pas charge";
   }
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        img{
            height:100px;
        }
    </style>
</head>
<body>
    
</body>
</html>