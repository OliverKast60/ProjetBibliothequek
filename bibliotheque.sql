
CREATE TABLE IF NOT EXISTS livre (
    numeroLivre INT NOT NULL AUTO_INCREMENT,
    titre VARCHAR (50) NOT NULL,
    centre INT NOT NULL,
    editeur VARCHAR (50) NOT NULL,
    etat VARCHAR (50) NOT NULL,
    dateAchat DATE NOT NULL, 
    PRIMARY KEY (numeroLivre) 
);

CREATE TABLE IF NOT EXISTS auteurLivre (
    idAuteur INT NOT NULL AUTO_INCREMENT,
    numeroLivre INT NOT NULL,
    auteur VARCHAR (50) NOT NULL,
    PRIMARY KEY (idAuteur),
    FOREIGN KEY (numeroLivre) REFERENCES livre (numeroLivre) 
);

CREATE TABLE IF NOT EXISTS abonne (
    numeroAbonne INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR (50) NOT NULL,
    prenom VARCHAR (50) NOT NULL,
    caution INT NOT NULL,
    adresse VARCHAR(50) NOT NULL,
    PRIMARY KEY (numeroAbonne) 
);

CREATE TABLE IF NOT EXISTS emprunt (
    idEmprunt INT NOT NULL AUTO_INCREMENT,
    numeroLivre INT NOT NULL,
    numeroAbonne INT NOT NULL,
    dateEmprunt DATE NOT NULL,
    dateRetour DATE,
    PRIMARY KEY (idEmprunt),
    FOREIGN KEY (numeroLivre) REFERENCES livre (numeroLivre),
    FOREIGN KEY (numeroAbonne) REFERENCES abonne (numeroAbonne)
);