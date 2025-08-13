
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RetournerLivre</title>
    <?php include_once "../includes/fromwork.php"?>

</head>
<body>
    <?php include_once "../includes/header.php"?>
    <div class="content">
        <section>
            <h3 style="text-align: center; color:GRAY; margin-top: 10px;"><strong>RETOURNER UN LIVRE</strong></h3><hr>
            <h5 style="text-align: center ; ">Entrer les parametres du retour du livre</h5>
        </section>
        <form action="../controllers/emprunterLivre.php" method="POST">
            <section class="row" style="margin-top: 15px;">
            <div class="col-4"></div>
            <div class="col-4">
                <label class="form-label">Abonne</label>
                <select name="numeroAbonne"class="form-control" id="">
                    <option value="">Choisissez un Abonne</option>
                    <?php
                        // foreach ($abonnes = getListeAbonnesEmprunteurs() as $abonne){
                        //     echo "<option value = ".$abonne-> getNumeroAbonnes().">".$abonne->getNom() "</option>";//en php on met (->) pour acceder a la methode contraire en java ou on met (.)
                        // }
                    ?>
                </select> 
                <br>
                <label class="form-label">Livre</label>
                <select name="numeroLivre"class="form-control" id="">
                    <option value="">Choisissez un Livre</option>
                    <?php
                    
                    ?>
                </select> 
                <Label class="form-label">Date emprunt</Label>
                <input type="Date" class="form-control" name="DateEmprunt" readonly required>
                <br>
                <button type="submit" value="Envoyer" class="btn btn-block" style="background-color: gray; color : white; width : 200px; margin-left: auto; margin-right: auto" >Enregistrer</button>
            </div>
            <div class="col-4"></div>
            </section>
        </form>
        <br>
        <div class="mx-5">
            <div class="text-center"><h2>SITUATION DES EMPRUNTS</h2></div>
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Numero d'emprunt</th>
                        <th>Livre</th>
                        <th>Abonne</th>
                        <th>Date d'Emprunt</th>
                        <th>Date de Remise</th>
                    </tr>
                </thead>
                <!-- DU PHP LEGER -->
                <?php
                    // $emprunts = getListeEmprunt();//
                    // for($i = 0; $i < count($emprunts); i++){
                    //     echo "<tr>";
                    //     echo "<th scope =\"row\">".$emprunts[$i]->getIdEmprunt()."</th>";
                    //     echo "<td scope =\"row\">".$emprunts[$i]->getTitreLivre()."</td>";
                    //     echo "<td scope =\"row\">".$emprunts[$i]->getNomAbonne()."</td>";
                    //     echo "<td scope =\"row\">".$emprunts[$i]->getDateEmprunt()."</td>";
                    //     echo "<td scope =\"row\">".$emprunts[$i]->getDateRetour()."</td>";
                    // }
                ?>
            </table>
        </div>
    </div>

    <?php include_once "../includes/fromwork2.php"?>

</body>
</html>