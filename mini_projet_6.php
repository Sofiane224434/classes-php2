<?php

abstract class Forme
{
    protected $nom;

    public function __construct($nom)
    {
        $this->nom = $nom;
    }

    abstract public function calculerAire();

    public function afficher()
    {
        echo "La forme est : " . $this->nom . "\n";
        echo "L'aire est : " . $this->calculerAire() . "\n";
    }
}

class Cercle extends Forme
{
    private $rayon;

    public function __construct($rayon)
    {
        parent::__construct("Cercle");
        $this->rayon = $rayon;
    }

    public function calculerAire()
    {
        return pi() * $this->rayon * $this->rayon;
    }
}

class Rectangle extends Forme
{
    private $largeur;
    private $hauteur;

    public function __construct($largeur, $hauteur)
    {
        parent::__construct("Rectangle");
        $this->largeur = $largeur;
        $this->hauteur = $hauteur;
    }

    public function calculerAire()
    {
        return $this->largeur * $this->hauteur;
    }
}

// Créer des formes

$cercle = new Cercle(5);
$rectangle = new Rectangle(4, 6);
// $forme = new Forme("Forme Générique"); Ceci générera une erreur car Forme est abstraite

// Tester les méthodes

$cercle->afficher();
$rectangle->afficher();
$cercle->calculerAire();
$rectangle->calculerAire();
