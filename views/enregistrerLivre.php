
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EnregistrerLivre</title>
    <?php include_once "../includes/fromwork.php"?>

</head>
<body>
    <?php include_once "../includes/header.php"?>
    <?php include_once "../controllers/getListeLivres.php"?>
    <div class="content">
        <section>
            <h3 style="text-align: center; color:GRAY; margin-top: 10px;"><strong>ENREGISTREMENT D'UN LIVRE</strong></h3><hr>
            <h5 style="text-align: center ; ">Entrer les parametres du livre</h5>
        </section>
        <form action="../controllers/enregistrerLivre.php" method="POST">
            <section class="row" style="margin-top: 15px;">
            <div class="col-4"></div>
            <div class="col-4">
                <label class="form-label">Titre</label>
                <input type="text" class="form-control" name="Titre" required><!-- form control et form label sont de class que nous fourni bootstrap -->
                <br>
                <label class="form-label">Center</label>
                <select class="form-control" name="Centre" id="" required>
                    <option value="">Choisissez un Centre</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
                <br>
                <label class="form-label">Editeur</label>
                <input type="text" class="form-control" name="Editeur" required>
                <br>
                <label class="form-label">Etat</label>
                <select class="form-control" name="Etat" id="">
                    <option value="Disponible">Disponible</option>
                    <option value="Emprunter">Emprunter</option>
                </select>
                <br>
                <label class="form-label">Date d'achat</label>
                <input type="date" class="form-control" name="DateAchat" required>
                <br>
                <button type="submit" value="Envoyer" class="btn btn-block" style="background-color: gray; color : white; width : 200px; margin-left: auto; margin-right: auto" >Enregistrer</button>
            </div>
            <div class="col-4"></div>
            </section>
        </form>
        <br>
        <div class="mx-5">
            <div class="text-center"><h2>LES LIVRES</h2></div>
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th></th>
                        <th>Numero Livre</th>
                        <th>Titre</th>
                        <th>Centre</th>
                        <th>Editeur</th>
                        <th>Etat</th>
                        <th>Date d'achat</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <!-- DU PHP LEGER -->
                <?php
                    $livres = getListeLivres();//
                    for($i = 0; $i < count($livres); $i++){
                        echo "<tr>";
                        echo "<td scope =\"row\">"."<input type=\"checkbox\" "."value=\"".$livres[$i]->getNumeroLivre()."\"".">"."</td>";
                        echo "<th scope =\"row\">".$livres[$i]->getNumeroLivre()."</th>";
                        echo "<td scope =\"row\">".$livres[$i]->getTitre()."</td>";
                        echo "<td scope =\"row\">".$livres[$i]->getCentre()."</td>";
                        echo "<td scope =\"row\">".$livres[$i]->getEditeur()."</td>";
                        echo "<td scope =\"row\">".$livres[$i]->getEtat()."</td>";
                        echo "<td scope =\"row\">".$livres[$i]->getDateAchat()."</td>";
                        echo "<td>suprimer</td><td>modifier</td>";
                    }
                ?>
            </table>
        </div>
    </div>
    <?php include_once "../includes/fromwork2.php"?>

</body>
</html>