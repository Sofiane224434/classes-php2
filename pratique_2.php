<?php

class CompteBancaire
{
    private $titulaire;
    private $solde;
    private $numeroCompte;

    public function __construct($titulaire, $soldeInitial = 0, $numeroCompte = null)
    {
        $this->titulaire = $titulaire;
        $this->solde = $soldeInitial;
        $this->numeroCompte = $numeroCompte ?? "FR" . rand(1000000000, 9999999999);
    }

    public function getSolde()
    {
        return $this->solde;
    }

    public function getNumeroCompte()
    {
        return $this->numeroCompte;
    }

    public function deposer($montant)
    {
        if ($montant <= 0) {
            throw new Exception("Le montant du dépôt doit être positif.");
        }
        $this->solde += $montant;
    }

    public function retirer($montant)
    {
        if ($montant <= 0) {
            throw new Exception("Le montant du retrait doit être positif.");
        }
        if ($montant > $this->solde) {
            throw new Exception("Fonds insuffisants pour le retrait.");
        }
        $this->solde -= $montant;
    }

    public function virer(CompteBancaire $compteDestinataire, $montant)
    {
        if ($montant > 0 && $montant <= $this->solde) {
            $this->retirer($montant);
            $compteDestinataire->deposer($montant);
            echo "Virement de {$montant} effectué vers le compte {$compteDestinataire->getNumeroCompte()}.\n";
        } else {
            throw new Exception("Fonds insuffisants ou montant invalide pour le virement.");
        }
    }

}

// Tests
$compte1 = new CompteBancaire("Alice Martin", 1000);
$compte2 = new CompteBancaire("Bob Dupont", 500);
$compte1->deposer(300);
$compte1->retirer(200);
$compte1->virer($compte2, 150);
echo "Solde du compte 1: " . $compte1->getSolde() . "\n";
echo "Solde du compte 2: " . $compte2->getSolde() . "\n";