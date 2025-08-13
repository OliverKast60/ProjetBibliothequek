<?php
include '../configuration/config.php';
include '../models/abonne.php';

function getListeAbonnes(){
    return abonne::getAbonnes();// on apellle la methode avec deux double point (::)
    // return Livre ::getLivreById();
}
// function getListeAbonnesEmprunteurs(){

//     $abonnesEmprunteur = [];
//     $idAbonneEmprunteurs = Emprunt :: getNumeroAbonnes();
//     for ($i = 0; count($idAbonneEmprunteurs); $i++){
//         $abonneEmprunteur = Abonne::getAbonneById($$idAbonneEmprunteurs[$i]);
//         array_push($abonnesEmprunteurs , $abonneEmprunteur);
//     }
// }
?>