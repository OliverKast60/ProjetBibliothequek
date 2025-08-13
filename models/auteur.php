<?php 
class Auteur{
    private $numeroLivre;
    private $auteur;


    public function __construct($numeroLivre, $auteur)
    {
        $this->numeroLivre=$numeroLivre;
        $this->auteur=$auteur;
        
    }
    public function enregistrerAuteur(){
        global $db;
        $resultat = false;

        $numeroLivre = $this->numeroLivre;
        $auteur = $this->auteur;

        $requete = "INSERT INTO auteurLivre (numeroLivre, auteur) VALUES (:numeroLivre, :auteur)";

        $stetment = $db->prepare($requete); //Preparela requete pour l'execution

        $execution = $stetment -> execute(
        [
            ':numeroLivre'=>$numeroLivre,
            ':auteur'=>$auteur
        ]);

        if ($execution){
            $resultat = true;
        }
        return $resultat;
        
    }

    static function getAuteurs(){
        global $db;
        $requete = 'SELECT * FROM auteurLivre WHERE 1';
        $stetment = $db->prepare($requete);
        $execution = $stetment->execute([]);
        $auteurs = [];
        if ($execution){
            while ($data=$stetment -> fetch()){
                $auteur = new Auteur($data['numeroLivre'], $data['auteur']);
                array_push($auteurs,$auteur);
            }
            return $auteurs;
        } else return [];
    }

    public function getTitreLivre(){
        global $db;
        $requete = 'SELECT titre FROM livre JOIN auteurLivre ON livre.numeroLivre=:numeroLivre';//on fait une jointure entre auteur et livre
        $stetment = $db->prepare($requete);
        $execution = $stetment -> execute(
            [
                ':numeroLivre'=>$this->getNumeroLivre()
            ]
        );
        if($execution){
            if($data=$stetment->fetch()){
                $titreLivre = $data['titre'];
                return $titreLivre;
            }
            else return null;
        }
        else return null;
    }
    public function getIdAuteur(){
        global $db;
        $requete = 'SELECT idAuteur FROM auteurLivre WHERE numeroLivre = :numeroLivre AND auteur =:auteur ';
        $stetment = $db->prepare($requete);
        $execution =$stetment->execute([
            ':numeroLivre'=>$this->getNumeroLivre(),
            ':auteur'=>$this->getAuteur(),
            
        ]);

        if ($execution){
            if ($data = $stetment->fetch()){
                $idAuteur = $data['idAuteur'];
                return $idAuteur;
            } else return null;
        } else return null;
    }      

    /**
     * Get the value of numeroLivre
     */ 
    public function getNumeroLivre()
    {
        return $this->numeroLivre;
    }

    /**
     * Get the value of auteur
     */ 
    public function getAuteur()
    {
        return $this->auteur;
    }
}

?>