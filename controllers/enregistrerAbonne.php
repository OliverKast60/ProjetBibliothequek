<?php
include '../configuration/config.php';
include '../models/abonne.php';

$Nom = $_POST['Nom'];
$Prenom = $_POST['Prenom'];
$Caution = $_POST['Caution'];
$Adresse = $_POST['Adresse'];


$abonne = new Abonne($Nom,$Prenom,$Caution,$Adresse);
if ($abonne->enregistrerAbonne()) {
    header("location:../views/enregistrerAbonne.php");
}
?>