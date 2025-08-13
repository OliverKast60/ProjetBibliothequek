<?php 
class Emprunt{
    private $numeroLivre;
    private $numeroAbonne;
    private $dateEmprunt;
    private $dateRetour;

    public function __construct($numeroLivre, $numeroAbonne, $dateEmprunt, $dateRetour)
    {
        $this->numeroLivre = $numeroLivre;
        $this->numeroAbonne = $numeroAbonne;
        $this->dateEmprunt = $dateEmprunt;
        $this->dateRetour = $dateRetour;
    }

    public function enregistrerEmprunt(){
        global $db;
        $numeroLivre = $this->numeroLivre;
        $numeroAbonne = $this->numeroAbonne;
        $dateEmprunt = $this->dateEmprunt;
        $dateRetour = $this->dateRetour;

        $requette = "INSERT INTO Emprunt (numeroLivre, numeroAbonne, dateEmprunt, dateRetour) VALUES (:numeroLivre,:numeroAbonne,:dateEmprunt,:dateRetour)";
        $stmt = $db->prepare($requette);
        $execution = $stmt->execute([
            ':numeroLivre'=>$numeroLivre,
            ':numeroAbonne'=>$numeroAbonne,
            ':dateEmprunt'=>$dateEmprunt,
            ':dateRetour'=>$dateRetour,
        ]);
        if($execution){
            return true;
        }
    }

    static function getEmprunt(){
        global $db;
        $requette = "SELECT * FROM emprunt WHERE 1";
        $stmt = $db->prepare($requette);
        $execution = $stmt->execute();

        $emprunts = [];
        if($execution){
            while($data = $stmt->fetch()){
                $emprunt = new Emprunt($data['numeroLivre'], $data['numeroAbonne'],$data['date_Emprunt'],$data['dateRetour']);
                array_push($emprunts, $emprunt);
            }
        }
    }

}