<?php
include '../configuration/config.php';
include '../models/emprunt.php';
include '../models/livre.php';

$numeroLivre = $_POST['numeroLivre'];
$numeroAbonne = $_POST['numeroAbonne'];
$dateEmprunt = $_POST['Y-m-d'];
$dateRetour = null;


$emprunt = new Emprunt($numeroLivre,$numeroAbonne,$dateEmprunt,$dateRetour);
if ($emprunt->enregistrerEmprunt()) {
    Livre::getTitreById($numeroLivre)->setEtat('Emprunte');
    header("location:../views/emprunterLivre.php");
}

?>