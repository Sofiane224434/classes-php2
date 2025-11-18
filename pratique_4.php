<?php

class Animal
{
    private $nom;
    private $age;

    public function __construct($nom, $age)
    {
        $this->nom = $nom;
        $this->age = $age;
    }

    public function cri()
    {
        echo "{$this->nom} cri.";
    }

    public function sePresenter()
    {
        echo "Je m'appelle {$this->nom} et j'ai {$this->age} ans.\n";
    }
}

class Chien extends Animal
{
    private $race;
    public function __construct($nom, $age, $race)
    {
        parent::__construct($nom, $age);
        $this->race = $race;
    }

    public function cri()
    {
        echo "Wouf Wouf!";
    }

    public function lancerBalle()
    {
        echo (rand(0, 1) ? "Le chien a ramené la balle!" : "Le chien s'en fiche.");
    }
}

class Chat extends Animal
{
    public function __construct($nom, $age)
    {
        parent::__construct($nom, $age);
    }
    public function cri()
    {
        echo "Miaou Miaou!";
    }

    public function attraperSouris()
    {
        echo (rand(0, 1) ? "Le chat a attrapé " . rand(1, 5) . " souris" : "Le chat n'a pas attrapé de souris");
    }
}

class Vache extends Animal
{
    private $productionLait;
    public function __construct($nom, $age, $productionLait = 0)
    {
        parent::__construct($nom, $age);
        $this->productionLait = $productionLait;
    }
    public function cri()
    {
        echo "Meuh Meuh!";
    }

    public function tirerLait()
    {
        $this->productionLait += $Laits = rand(5, 20);
        echo "La vache a produit actuellement {$Laits} litres de lait. Total lait: {$this->productionLait} litres.";
    }
}

// Zoo virtuel
$zoo = [
    new Chien("Rex", 5, "Berger Allemand"),
    new Chat("Félix", 3),
    new Vache("Marguerite", 7, 25),
    new Chien("Max", 2, "Labrador"),
    new Chat("Mistigri", 1)
];

echo "=== CONCERT DU ZOO ===\n";
foreach ($zoo as $animal) {
    $animal->sePresenter();
    $animal->cri();
    echo "\n";
}