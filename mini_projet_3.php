<?php

class PorteFeuille
{
    private $proprietaire;
    private $argentdisponible;

    public function __construct($proprietaire, $argentdisponible)
    {
        $this->proprietaire = $proprietaire;
        $this->argentdisponible = $argentdisponible;

        echo "👛 Portefeuille créé pour " . $this->proprietaire . " avec " . $this->argentdisponible . "€\n";
    }

    public function getArgent()
    {
        return $this->argentdisponible;
    }

    public function ajouterArgent($montant)
    {
        if ($montant > 0) {
            $this->argentdisponible += $montant;
            echo "✅ Ajout de " . $montant . "€\n";
        } else {
            echo "❌ Montant invalide !\n ";
        }
    }

    public function retirerArgent($montant)
    {
        if ($montant > 0 && $montant <= $this->argentdisponible) {
            $this->argentdisponible -= $montant;
            echo "✅ Retrait de " . $montant . "€\n";
        } elseif ($montant > $this->argentdisponible) {
            echo "❌ Fonds insuffisant !\n";
        } else {
            echo "❌ Montant invalide !\n ";
        }
    }
}

// créer une instance de PorteFeuille

$monPorteFeuille = new PorteFeuille("Sofiane", 100);

// Tester les méthodes
$monPorteFeuille->ajouterArgent(50);
$monPorteFeuille->retirerArgent(30);
$monPorteFeuille->retirerArgent(500);
$monPorteFeuille->ajouterArgent(-20);
echo $monPorteFeuille->getArgent();
