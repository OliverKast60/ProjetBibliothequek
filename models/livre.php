<?php 
class livre{
    private $titre;
    private $centre;
    private $editeur;
    private $etat;
    private $dateAchat;


    public function __construct($titre, $centre, $editeur,$etat, $dateAchat)
    {
        $this->titre=$titre;
        $this->centre=$centre;
        $this->editeur=$editeur;
        $this->etat=$etat;
        $this->dateAchat=$dateAchat;
    }
    public function enregistrerLivre(){
        global $db;
        $resultat = false;

        $titre = $this->titre;
        $centre = $this->centre;
        $editeur = $this->editeur;
        $etat = $this->etat;
        $dateAchat = $this->dateAchat;

        $requete = "INSERT INTO livre (titre, centre, editeur, etat, dateAchat) VALUES (:titre, :centre, :editeur, :etat, :dateAchat)";

        $stetment = $db->prepare($requete); //Preparela requete pour l'execution

        $execution = $stetment -> execute([
            ':titre'=>$titre,
            ':centre'=>$centre,
            ':editeur'=>$editeur,
            ':etat'=>$etat,
            ':dateAchat'=>$dateAchat
        ]);

        if ($execution){
            $resultat = true;
        }
        return $resultat;
        
    }

    static function getTitreById($numeroLivre){
        global $db;
        $requete = 'SELECT*FROM livre WHERE numeroLivre = :numeroLivres';
        $stetment = $db->prepare($requete);
        $execution = $stetment->execute([
            'numeroLivre'=>$numeroLivre
        ]);

        if ($execution){
            if ($data = $stetment->fetch()){
                $livre = new Livre($data['titre'], $data['centre'], $data['editeur'], $data['etat'], $data['dateAchat']);
                return $livre;
            } else return null;
        }else return null;
    }

    static function getLivresDispo(){
        $etat = 'Disponible';
        global $db;
        $requete = 'SELECT*FROM livre WHERE etat = :etat';
        $stetment = $db -> prepare($requete);
        $execution = $stetment->execute([
            ':etat'=>$etat
        ]);
        $livre = [];
        if ($execution){
            while ($data=$stetment -> fetch()){
                $livre = new Livre ($data['titre'], $data['centre'], $data['editeur'], $data['etat'], $data['dateAchat']);
                array_push($livres,$livre);
            }
            return $livres;
        } else return [];
    }

    public function getNumeroLivre(){
        global $db;
        $requete = 'SELECT numeroLivre FROM livre WHERE titre = :titre AND centre =:centre AND editeur = :editeur';
        $stetment = $db->prepare($requete);
        $execution =$stetment->execute([
            ':titre'=>$this->getTitre(),
            ':centre'=>$this->getCentre(),
            'editeur'=>$this->getEditeur()
        ]);

        if ($execution){
            if ($data = $stetment->fetch()){
                $numeroLivre = $data['numeroLivre'];
                return $numeroLivre;
            } else return null;
        } else return null;
    }

    static function getLivres(){
        global $db;
        $requete = 'SELECT * FROM livre WHERE 1';
        $stetment = $db->prepare($requete);
        $execution = $stetment->execute([]);
        $livres = [];
        if ($execution){
            while ($data=$stetment -> fetch()){
                $livre = new Livre ($data['titre'], $data['centre'], $data['editeur'], $data['etat'], $data['dateAchat']);
                array_push($livres,$livre);
            }
            return $livres;
        } else return [];
    }

    
    public function getTitre()
    {
        return $this->titre;
    }

    
    public function getCentre()
    {
        return $this->centre;
    }

    
    public function getEditeur()
    {
        return $this->editeur;
    }

     
    public function getEtat()
    {
        return $this->etat;
    }
     
   public function getDateAchat()
   {
       return $this->dateAchat;
   }

  
   public function setTitre($titre)
   {
       $this->titre = $titre;

       return $this;
   }

   
   public function setCentre($centre)
   {
       $this->centre = $centre;

       return $this;
   }

   
   public function setEditeur($editeur)
   {
       $this->editeur = $editeur;

       return $this;
   }

  
   public function setEtat($etat)
   {
        global $db;
        $query = 'UPDATE livre SET etat = :etat WHERE numeroLivre = :numeroLivre';
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':etat'=>$etat,
            ':numeroLivre'=>$this->getNumeroLivre(),
        ]);

       return $this;
   }

   
   public function setDateAchat($dateAchat)
   {
       $this->dateAchat = $dateAchat;

       return $this;
   }
}
?>
