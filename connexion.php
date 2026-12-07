<?php
$host = "localhost";
$user="root";
$passe ="";
$db= "gestion_etudiants";

$connexion = mysqli_connect("localhost","root" ,"" ,"gestion_etudiants");
if(!$connexion){
    die("Erreur connexion : " .mysqli_connect_error());
}
?>