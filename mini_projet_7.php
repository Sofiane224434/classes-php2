<?php

interface PaymentInterface
{
    public function payer($montant);
    public function rembourser($montant);
}

class CarteBancaire implements PaymentInterface
{
    private $numero;

    public function __construct($numero)
    {
        $this->numero = $numero;
    }

    public function payer($montant)
    {
        echo "💳 Paiement de $montant € par carte ****" . substr($this->numero, -4) . "\n";
    }

    public function rembourser($montant)
    {
        echo "💳 Remboursement de $montant € sur la carte ****" . substr($this->numero, -4) . "\n";
    }
}

class PayPal implements PaymentInterface
{
    private $email;

    public function __construct($email)
    {
        $this->email = $email;
    }

    public function payer($montant)
    {
        echo "🅿️  Paiement PayPal de $montant € via ($this->email)\n";
    }

    public function rembourser($montant)
    {
        echo "🅿️  Remboursement de PayPal $montant € via ($this->email)\n";
    }
}

class Crypto implements PaymentInterface
{
    private $wallet;

    public function __construct($wallet)
    {
        $this->wallet = $wallet;
    }

    public function payer($montant)
    {
        echo "₿ Paiement crypto de $montant € depuis wallet " . substr($this->wallet, 0, 8) . "...\n";
    }

    public function rembourser($montant)
    {
        echo "₿ Remboursement crypto de $montant €\n";
    }
}

function traiterPaiement(PaymentInterface $methode, $montant)
{
    echo "🛒 COMMANDE : $montant €\n";
    $methode->payer($montant);
    echo "✅ Paiement validé !\n";
}

// Créer les objets de paiement
$carte = new CarteBancaire("1234567812345678");
$paypal = new PayPal("user@example.com");
$crypto = new Crypto("1A1zP1eP5QGefi2DMPTfTL5SLmv7DivfNa");

// Tester les méthodes de paiement
traiterPaiement($carte, 100);
traiterPaiement($paypal, 50);
traiterPaiement($crypto, 200);