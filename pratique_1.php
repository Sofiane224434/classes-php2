<?php

class Stagiaire
{
    public $nom;
    public $prenom;
    public $age;
    public $formation;
    public static $nombreStagiaires = 0;

    public function __construct($nom, $prenom, $age, $formation)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->age = $age;
        $this->formation = $formation;
        self::$nombreStagiaires++;
    }

    public function sePresenter()
    {
        return "Bonjour, je suis {$this->prenom} {$this->nom}, j'ai {$this->age} ans et je suis en formation {$this->formation}.";
    }

    public static function afficherTotal()
    {
        echo "Nombre total de stagiaires : " . self::$nombreStagiaires;
    }
}

// Tests
$s1 = new Stagiaire("Dupont", "Marie", 25, "DWWM");
$s1->sePresenter();
$s2 = new Stagiaire("Martin", "Lucas", 22, "DWWM");
$s2->sePresenter();
$s3 = new Stagiaire("Bernard", "Sophie", 28, "CDA");
$s3->sePresenter();
// Appel de la méthode statique
Stagiaire::afficherTotal();