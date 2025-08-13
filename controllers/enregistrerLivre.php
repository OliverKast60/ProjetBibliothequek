<?php
include '../configuration/config.php';
include '../models/livre.php';

$Titre = $_POST['Titre'];
$Centre = $_POST['Centre'];
$Editeur = $_POST['Editeur'];
$Etat = $_POST['Etat'];
$DateAchat = $_POST['DateAchat'];


$livre = new Livre($Titre,$Centre,$Editeur,$Etat,$DateAchat);
if ($livre -> enregistrerLivre()) {
    header("location:../views/enregistrerLivre.php");
}
?>