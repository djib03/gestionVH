<?php

class Personne
{

    public string $nom;
    public string $prenom;
    public string $age;
    private $conn; // Connexion à la base de données


    public function __construct($nom, $prenom, $age, $conn)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->age = $age;
        $this->conn = $conn;
    }

    //Fonction afficher
    public function getInfoPersonne()
    {
        return "Nom " . $this->nom . "</br> Prenom" . $this->prenom . "</br> Age" . $this->age;
    }


    public function setPersonne($nom, $prenom, $age)
    {

        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->age = $age;
    }
}

class Enseignant extends Personne
{
    public $matiere1;
    public $matiere2;
    public $volumeHorMat1;
    public $volumeHorMat2;
    public $tarifHoraire;
    private $conn;



    public function __construct($nom, $prenom, $age, $matiere1, $matiere2, $volumeHorMat1, $volumeHorMat2, $tarifHoraire, $conn)
    {
        parent::__construct($nom, $prenom, $age, $conn);
        $this->matiere1 = $matiere1;
        $this->matiere2 = $matiere2;
        $this->volumeHorMat1 = $volumeHorMat1;
        $this->volumeHorMat2 = $volumeHorMat2;
        $this->tarifHoraire = $tarifHoraire;
    }


    public  function ajouterEnseignant()
    {
        $sql = "INSERT INTO enseignant(nom, prenom, age, matiere1, matiere2, volumeHorMat1,volumeHorMat2, tarifHoraire  ) VALUE('$this->nom', $this->prenom, $this->age, '$this->matiere1', '$this->matiere2' ,$this->volumeHorMat1,$this->volumeHorMat2 ,$this->tarifHoraire    )";


        if (($this->conn->query($sql) === true)) {
            // echo "Produit inserer avec succes";
        } else
            echo 'erreur' . $this->conn->error;
    }

    public function EnseigneMatiere()
    {
        return  'Matieres enseignees et leur volume horaire </br> ' . $this->matiere1 .  $this->volumeHorMat1 .  'et' . $this->matiere2 . $this->volumeHorMat2;
    }


    public function Nbreheure()
    {
        $NbreTotal = $this->volumeHorMat1 + $this->volumeHorMat2;
        return "Le cout Total de l'enseignant est " . $NbreTotal * $this->tarifHoraire;
    }


    public function  AfficheEnseignant()
    {

        $nombreHeure = ($this->volumeHorMat1 + $this->volumeHorMat2) * $this->tarifHoraire;
        return "Nom " . $this->nom . "</br> Prenom" . $this->prenom . "</br> Age" . $this->age . "</br>Matieres Enseignees"  . $this->matiere1 . "et"  . $this->matiere2 . "Nombre d'heure:" . $nombreHeure;
    }
}
