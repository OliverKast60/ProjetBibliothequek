<div class="header">
    <!--  ENTETE  -->
    <header class="row" style="background-color: gray; text-align: center;">
        <!-- Première partie de l'entete: Le nom de l'application -->
        <div class="col-6">
            <a href="accueil.php" style="color: white;">
                <h2 style="margin-top: 7px;">BIBLIOTHEQUE</h2>
            </a>
        </div>

        <!-- Deuxieme partie de l'entete: La barre de navigation-->
        <div class="col-6">

            <!-- caracteristiques bootsrap de la barre de navigation-->
            <nav class="navbar navbar-expand-sm  navbar-dark">
                    <ul class="navbar-nav" style="margin-left: 250px;">
                        <li class="dropdown">
                            <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#">Enregistrement<span class="caret"></span></a>
                            <ul class="dropdown-menu" style="background-color: gray; width: 230px;">
                                <li>
                                    <p><a href="enregistrerLivre.php" style="color:white;margin-left: 20px;">Enregistrer un Livre</a></p>
                                </li>
                                <li>
                                    <p><a href="enregistrerAbonne.php" style="color: white;margin-left: 20px;">Enregistrer un Abonné</a></p>
                                </li>
                                <li>
                                    <p><a href="enregistrerAuteur.php" style="color: white;margin-left: 20px;">Enregistrer un Auteur</a></p>
                                </li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#">Emprunt<span class="caret"></span></a>
                            <ul class="dropdown-menu" style="background-color: GRAY; width: 230px;">
                                <li>
                                    <p><a href="emprunterLivre.php" style="color:white; margin-left: 20PX;">Emprunter Un Livre</a></p>
                                </li>
                                <li>
                                    <p><a href="retournerLivre.php" style="color: white; margin-left: 20PX;margin-top: 30px;">Retourner Un Livre</a></p>
                                </li>
                            </ul>
                        </li>
                    </ul>
            </nav>
        </div>
    </header>