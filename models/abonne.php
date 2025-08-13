<?php 
class Abonne{
    private $nom;
    private $prenom;
    private $caution;
    private $adresse;


    public function __construct($nom, $prenom, $caution, $adresse)
    {
        $this->nom=$nom;
        $this->prenom=$prenom;
        $this->caution=$caution;
        $this->adresse=$adresse;
    }
    public function enregistrerAbonne(){
        global $db;
        $resultat = false;

        $nom = $this->nom;
        $prenom = $this->prenom;
        $caution = $this->caution;
        $adresse = $this->adresse;

        $requete = "INSERT INTO abonne (nom, prenom, caution, adresse) VALUES (:nom, :prenom, :caution, :adresse)";

        $stetment = $db->prepare($requete); //Preparela requete pour l'execution

        $execution = $stetment -> execute([
            ':nom'=>$nom,
            ':prenom'=>$prenom,
            ':caution'=>$caution,
            ':adresse'=>$adresse,
        ]);

        if ($execution){
            $resultat = true;
        }
        return $resultat;
        
    }
    static function getAbonneById($numeroAbonne){
        global $db;
        $requete = 'SELECT*FROM abonne WHERE numeroAbonne = :numeroAbonne';
        $stetment = $db->prepare($requete);
        $execution = $stetment->execute([
            'numeroAbonne'=>$numeroAbonne
        ]);

        if ($execution){
            if ($data = $stetment->fetch()){
                $abonne = new Abonne($data['nom'], $data['prenom'], $data['caution'], $data['adresse']);
                return $abonne;
            } else return null;
        }else return null;
    }

    static function getAbonnes(){
        global $db;
        $requete = 'SELECT * FROM abonne WHERE 1';
        $stetment = $db->prepare($requete);
        $execution = $stetment->execute([]);
        $abonnes = [];
        if ($execution){
            while ($data=$stetment -> fetch()){
                $abonne = new Abonne($data['nom'], $data['prenom'], $data['caution'], $data['adresse']);
                array_push($abonnes,$abonne);
            }
            return $abonnes;
        } else return [];
    }


    public function getNumeroAbonne(){
        global $db;
        $requete = 'SELECT numeroAbonne FROM abonne WHERE nom = :nom AND prenom =:prenom AND caution = :caution';
        $stetment = $db->prepare($requete);
        $execution =$stetment->execute([
            ':nom'=>$this->getNom(),
            ':prenom'=>$this->getPrenom(),
            'caution'=>$this->getCaution()
        ]);

        if ($execution){
            if ($data = $stetment->fetch()){
                $numeroAbonne = $data['numeroAbonne'];
                return $numeroAbonne;
            } else return null;
        } else return null;
    }


    /**
     * Get the value of nom
     */ 
    public function getNom()
    {
        return $this->nom;
    }

    /**
     * Get the value of prenom
     */ 
    public function getPrenom()
    {
        return $this->prenom;
    }

    /**
     * Get the value of caution
     */ 
    public function getCaution()
    {
        return $this->caution;
    }

    /**
     * Get the value of adresse
     */ 
    public function getAdresse()
    {
        return $this->adresse;
    }
    }
?>
