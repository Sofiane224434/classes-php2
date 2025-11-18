<?php

trait Attaquant
{
    public function attaquer($cible)
    {
        echo $this->nom . " attaque " . $cible->nom . " en infligeant " . $this->attaque . " points de dégâts !\n";
        $cible->recevoirDegats($this->attaque);
    }
}

abstract class Personnage
{
    static private $totalPersonnages = 0;
    public $nom;
    public $vie;
    public $attaque;
    private $estVivant = true;
    public function __construct($nom, $vie, $attaque)
    {
        $this->nom = $nom;
        $this->vie = $vie;
        $this->attaque = $attaque;
        self::$totalPersonnages++;

        echo "✨ " . $this->nom . " entre dans l'arène ! (Vie: " . $this->vie . ", Attaque: " . $this->attaque . ")\n";
    }

    public function recevoirDegats($degats)
    {
        $this->vie -= $degats;
        echo $this->nom . " reçoit " . $degats . " points de dégâts. (Vie restante: " . max(0, $this->vie) . ")\n";
        if ($this->vie <= 0 && $this->estVivant) {
            $this->estVivant = false;
            self::$totalPersonnages--;
            echo "💀 " . $this->nom . " est vaincu !\n";
        }

    }

    static public function getTotalPersonnages()
    {
        return self::$totalPersonnages;
    }

    abstract public function crier();

}

class Guerrier extends Personnage
{
    use Attaquant;

    public function __construct($nom)
    {
        parent::__construct($nom, 100, 20);
    }

    public function crier()
    {
        echo "🗡️ POUR L'HONNEUR !\n";
    }
}

class Mage extends Personnage
{
    use Attaquant;

    public function __construct($nom)
    {
        parent::__construct($nom, 70, 35);
    }

    public function crier()
    {
        echo "🔮 PAR LA MAGIE !\n";
    }

    public function lancerSort($cible)
    {
        $sortDegats = 50;
        echo "✨ " . $this->nom . " lance BOULE DE FEU ! 💥\n";
        $cible->recevoirDegats($sortDegats);
    }
}

class Archer extends Personnage
{
    use Attaquant;

    public function __construct($nom)
    {
        parent::__construct($nom, 80, 25);
    }

    public function crier()
    {
        echo "🏹 TIR MORTEL !\n";
    }
}

class Arene
{
    public function combat($perso1, $perso2)
    {
        echo "⚔️ COMBAT : " . $perso1->nom . " VS " . $perso2->nom . "\n";
        $perso1->crier();
        $perso2->crier();
        while ($perso1->vie > 0 && $perso2->vie > 0) {
            $perso1->attaquer($perso2);
            if ($perso2->vie <= 0) {
                break;
            }
            $perso2->attaquer($perso1);
        }
        if ($perso1->vie > 0) {
            echo "🏆 " . $perso1->nom . " est le vainqueur !\n";
        } else {
            echo "🏆 " . $perso2->nom . " est le vainqueur !\n";
        }
    }
}


// Création des personnages

$guerrier = new Guerrier("Conan");
$mage = new Mage("Gandalf");
$archer = new Archer("Legolas");

// Création de l'arène
$arene = new Arene();

// combats

$arene->combat($guerrier, $mage);
$mage->lancerSort($guerrier);

// le gagnant vs l'archer
if ($guerrier->vie > 0) {
    $arene->combat($guerrier, $archer);
} else {
    $arene->combat($mage, $archer);
}

//affichage des statistiques finales
echo "📊 Statistiques finales :\n";
echo $guerrier->nom . " - Vie: " . max(0, $guerrier->vie) . "\n";
echo $mage->nom . " - Vie: " . max(0, $mage->vie) . "\n";
echo $archer->nom . " - Vie: " . max(0, $archer->vie) . "\n";

//le champion final
if ($guerrier->vie > 0) {
    echo "👑 Le champion final est " . $guerrier->nom . " !\n";
} elseif ($mage->vie > 0) {
    echo "👑 Le champion final est " . $mage->nom . " !\n";
} else {
    echo "👑 Le champion final est " . $archer->nom . " !\n";
}