<?php

class Instrument
{
    protected $nom;

    public function __construct($nom)
    {
        $this->nom = $nom;
    }

    public function jouer()
    {
        echo "🎵 " . $this->nom . " joue de la musique...\n";
    }
}

class Guitare extends Instrument
{
    public function __construct($nom)
    {
        parent::__construct($nom);
    }

    public function jouer()
    {
        echo "🎸 " . $this->nom . " : GLING GLING GLING ♪";
    }
}

class Piano extends Instrument
{
    public function __construct($nom)
    {
        parent::__construct($nom);
    }

    public function jouer()
    {
        echo "🎹 " . $this->nom . " : PLING PLING PLING ♪";
    }
}

class Batterie extends Instrument
{
    public function __construct($nom)
    {
        parent::__construct($nom);
    }

    public function jouer()
    {
        echo "🥁 " . $this->nom . " : BOUM BOUM CRASH ♪";
    }
}

$orchestre = [
    new Guitare("Fender"),
    new Piano("Yamaha"),
    new Batterie("Pearl")
];

foreach ($orchestre as $instrument) {
    $instrument->jouer();
    echo "\n";
}