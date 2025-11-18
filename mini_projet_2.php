<?php

class CompteBancaire
{
    public $titulaire;
    public $solde;

    public function __construct($titulaire, $solde = 0)
    {
        $this->titulaire = $titulaire;
        $this->solde = $solde;

        echo "✅ Compte créé pour " . $this->titulaire . " avec " . $this->solde . "€\n";
    }

    public function deposer($montant)
    {
        if ($montant > 0) {
            $this->solde += $montant;
            echo "💰 Dépôt de " . $montant . "€\n";
        } else {
            echo "❌ Montant de dépôt invalide.\n";
        }
    }

    public function afficherSolde()
    {
        echo "💰 Solde de " . $this->titulaire . " : " . $this->solde . "€\n";
    }
}

// Créer des objets CompteBancaire
$compte1 = new CompteBancaire("Jean", 1000);
$compte2 = new CompteBancaire("Marie", 500);

// Tester les méthodes
$compte1->deposer(200);
$compte1->afficherSolde();