<?php
include '../configuration/config.php';
include '../models/emprunt.php';

function getListeEmprunts(){
    return Emprunt::getEmprunts();// on apellle la methode avec deux double point (::)
    
}

?>