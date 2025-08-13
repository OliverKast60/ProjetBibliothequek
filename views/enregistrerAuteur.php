
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enregistrer Auteur</title>
    <?php include_once "../includes/fromwork.php"?>

</head>
<body>
    <?php include_once "../includes/header.php"?>
    <?php include_once "../controllers/getListeAuteurs.php"?>
    <?php include_once "../controllers/getListeLivres.php"?>
    <div class="content">
        <section>
            <h3 style="text-align: center; color:GRAY; margin-top: 10px;"><strong>ENREGISTREMENT D'UN AUTEUR</strong></h3><hr>
            <h5 style="text-align: center ; ">Entrer les parametres de l'auteur</h5>
        </section>
        <form action="../controllers/enregistrerAuteur.php" method="POST">
            <section class="row" style="margin-top: 15px;">
            <div class="col-4"></div>
            <div class="col-4">
                <label class="form-label">Livre</label>
                <select name="numeroLivre"class="form-control" id="">
                    <option value="">Choisissez un Livre</option>
                    <?php
                        foreach ($livres = getListeLivres() as $livre){
                            echo "<option value = ".$livre-> getNumeroLivre().">".$livre->getTitre()."</option>";//en php on met (->) pour acceder a la methode contraire en java ou on met (.)
                        }
                    ?>
                </select> 
                <br>
                <label class="form-label">Nom de l'auteur</label>
                <input type="text" class="form-control" name="NomAuteur" required>
                <br>
                <button type="submit" value="Envoyer" class="btn btn-block" style="background-color: gray; color : white; width : 200px; margin-left: auto; margin-right: auto" >Enregistrer</button>
            </div>
            <div class="col-4"></div>
            </section>
        </form>
        <br>
        <div class="mx-5">
            <div class="text-center"><h2>LES AUTEURS</h2></div>
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Numero Auteur</th>
                        <th>Livre</th>
                        <th>Nom</th>
                    </tr>
                </thead>
                <!-- DU PHP LEGER -->
                <?php
                    $auteurs = getListeAuteurs();//
                    for($i = 0; $i < count($auteurs); $i++){
                        echo "<tr>";
                        echo "<th scope =\"row\">".$auteurs[$i]->getIdAuteur()."</th>";
                        echo "<td scope =\"row\">".$auteurs[$i]->getTitreLivre()."</td>";
                        echo "<td scope =\"row\">".$auteurs[$i]->getAuteur()."</td>";
                    }
                ?>
            </table>
        </div>
    </div>

    <?php include_once "../includes/fromwork2.php"?>

</body>
</html>