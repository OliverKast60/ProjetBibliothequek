<?php
include '../configuration/config.php';
include '../models/livre.php';

function getListeLivres(){
    return Livre::getLivres();// on apellle la methode avec deux double point (::)
    // return Livre ::getLivreById();
}
function getListeLivresDispo(){
    return Livre::getLivresDispo();
}
?>