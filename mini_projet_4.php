<?php

class Animal
{
    protected $nom;

    public function __construct($nom)
    {
        $this->nom = $nom;
    }

    public function manger()
    {
        echo "🍖 " . $this->nom . " mange...\n";
    }

    public function dormir()
    {
        echo "💤 " . $this->nom . " dort...Zzz\n";
    }

}

class Chien extends Animal
{
    public function __construct($nom)
    {
        parent::__construct($nom);
    }

    public function aboyer()
    {
        echo "🐕 " . $this->nom . " : WOOF WOOF !\n";
    }
}

class Chat extends Animal
{
    public function __construct($nom)
    {
        parent::__construct($nom);
    }

    public function miauler()
    {
        echo "🐈 " . $this->nom . " : MIAOU !\n";
    }
}

class Oiseau extends Animal
{
    public function __construct($nom)
    {
        parent::__construct($nom);
    }

    public function voler()
    {
        echo "🐦 " . $this->nom . " vole dans le ciel !\n";
    }
}

// Créer les objets

$chien = new Chien("Rex");
$chat = new Chat("Minou");
$oiseau = new Oiseau("Tweety");

// Tester les méthodes

$chien->manger();
$chien->dormir();
$chien->aboyer();
$chat->manger();
$chat->dormir();
$chat->miauler();
$oiseau->manger();
$oiseau->dormir();
$oiseau->voler();