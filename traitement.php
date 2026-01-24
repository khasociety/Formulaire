<?php
   if(isset($_POST['salle'],$_POST['capacite'],$_POST['batiment'],$_POST['machine'], $_POST['type'])){
      echo "Informations sur les salles : "."<br>";
      echo "Nom de la salle : ".$_POST['salle']."<br>";
      echo "Capacite de la salle : ". $_POST['capacite']."<br>";
      echo "Batiment de la salle : ".$_POST['batiment']."<br>";
      echo "Disponibilite  des machine de la salle: ".$_POST['machine']."<br>";
      echo "Type de la salle : ";
   
      $tab=$_POST['type'];
      foreach($tab as $aff){
         echo $aff;
         
      }
      echo "<br>";
   }
   else{
      echo "Toutes les donnees n'ont pas ete recu";
   }
?>