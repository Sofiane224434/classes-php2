<?php

interface MoyenPaiement
{
    public function calculerFrais($montant);
    public function effectuerPaiement($montant);
}

class CarteCredit implements MoyenPaiement
{
    public function calculerFrais($montant)
    {
        return $montant * 0.03; // 3% de frais
    }

    public function effectuerPaiement($montant)
    {
        echo "Paiement de " . ($montant + $this->calculerFrais($montant)) . " EUR effectué par carte de crédit.";
    }
}

class Paypal implements MoyenPaiement
{
    public function calculerFrais($montant)
    {
        return $montant * 0.05 + 0.30; // 5% + 0.30 EUR de frais
    }

    public function effectuerPaiement($montant)
    {
        // Implémentation du paiement par carte de crédit
    }
}

class Virement implements MoyenPaiement
{
    public function calculerFrais($montant)
    {
        return 0; // Pas de frais pour les virements
    }

    public function effectuerPaiement($montant)
    {
        // Implémentation du paiement par carte de crédit
    }
}