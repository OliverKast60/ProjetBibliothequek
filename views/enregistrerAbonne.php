
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EnregistrerAbonne</title>
    <?php include_once "../includes/fromwork.php"?>

</head>
<body>
    <?php include_once "../includes/header.php"?>
    <?php include_once "../controllers/getListeAbonnes.php"?>
    <div class="content">
        <section>
            <h3 style="text-align: center; color:GRAY; margin-top: 10px;"><strong>ENREGISTREMENT D'UN ABONNE</strong></h3><hr>
            <h5 style="text-align: center ; ">Entrer les parametres de l'abonne</h5>
        </section>
        <form action="../controllers/enregistrerAbonne.php" method="POST">
            <section class="row" style="margin-top: 15px;">
            <div class="col-4"></div>
            <div class="col-4">
                <label class="form-label">Nom</label>
                <input type="text" class="form-control" name="Nom" required><!-- form control et form label sont de class que nous fourni bootstrap -->
                <br>
                <label class="form-label">Prenom</label>
                <input type="text" class="form-control" name="Prenom" required><!-- form control et form label sont de class que nous fourni bootstrap -->
                <br>
                <label class="form-label">Caution</label>
                <input type="number" class="form-control" name="Caution" required><!-- form control et form label sont de class que nous fourni bootstrap -->
                <br>
                <label class="form-label">Adresse</label>
                <input type="text" class="form-control" name="Adresse" required><!-- form control et form label sont de class que nous fourni bootstrap -->
                <br>
                <button type="submit" value="Envoyer" class="btn btn-block" style="background-color: gray; color : white; width : 200px; margin-left: auto; margin-right: auto" >Enregistrer</button>
            </div>
            <div class="col-4"></div>
            </section>
        </form>
        <br>
        <div class="mx-5">
            <div class="text-center"><h2>LES ABONNES</h2></div>
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Numero Abonne</th>
                        <th>Nom</th>
                        <th>Prenom</th>
                        <th>Montant Caution</th>
                        <th>Adresse</th>
                        <!-- <th>Date d'achat</th> -->
                    </tr>
                </thead>
                <!-- DU PHP LEGER -->
                <?php
                    $abonnes = getListeAbonnes();//
                    for($i = 0; $i < count($abonnes); $i++){
                        echo "<tr>";
                        echo "<th scope =\"row\">".$abonnes[$i]->getNumeroAbonne()."</th>";
                        echo "<th scope =\"row\">".$abonnes[$i]->getNom()."</td>";
                        echo "<th scope =\"row\">".$abonnes[$i]->getPrenom()."</td>";
                        echo "<th scope =\"row\">".$abonnes[$i]->getCaution()."</td>";
                        echo "<th scope =\"row\">".$abonnes[$i]->getAdresse()."</td>";
                    }
                ?>
            </table>
        </div>
    </div>

    <?php include_once "../includes/fromwork2.php"?>

</body>
</html>