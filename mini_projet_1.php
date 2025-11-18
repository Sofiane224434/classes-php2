<?php

class Voiture
{
    public $marque;
    public $vitesseMax;
    public $couleur;

    public function demarrer()
    {
        echo "🚗 Vrooooom ! La " . $this->marque . " démarre !\n";
    }

    public function klaxonner()
    {
        echo "🎺 POUET POUET ! (" . $this->couleur . ")\n";
    }


}

// Créer des objets Voiture

$ferrari = new Voiture();
$ferrari->marque = "ferrari";
$ferrari->vitesseMax = 320;
$ferrari->couleur = "Rouge";

$twingo = new Voiture();
$twingo->marque = "renaud twingo";
$twingo->vitesseMax = 150;
$twingo->couleur = "Jaune";

// Tester les méthodes
$ferrari->demarrer();
$twingo->demarrer();
$ferrari->klaxonner();
$twingo->klaxonner();