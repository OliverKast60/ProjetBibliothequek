<?php
include '../configuration/config.php';
include '../models/auteur.php';

$numeroLivre = $_POST['numeroLivre'];
$auteur = $_POST['NomAuteur'];



$abonne = new Auteur($numeroLivre,$auteur);
if ($abonne->enregistrerAuteur()) {
    header("location:../views/enregistrerAuteur.php");
}
?>