<?php

class Produit
{
    private $nom;
    private $prixHT;
    private $quantiteStock;
    private $tva;

    public function __construct($nom, $prixHT, $quantiteStock, $tva = 20)
    {
        $this->nom = $nom;
        $this->prixHT = $prixHT;
        $this->quantiteStock = $quantiteStock;
        $this->tva = $tva;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function getPrixHT()
    {
        return $this->prixHT;
    }

    public function getQuantiteStock()
    {
        return $this->quantiteStock;
    }

    public function getTVA()
    {
        return $this->tva;
    }

    public function setPrixHT($prixHT)
    {
        if ($prixHT > 0) {
            $this->prixHT = $prixHT;
        } else {
            throw new Exception("Le prix doit être positif.");
        }
    }

    public function getPrixTTC()
    {
        return $this->prixHT * (1 + $this->tva / 100);
    }

    public function ajouterStock($quantite)
    {
        if ($quantite > 0) {
            $this->quantiteStock += $quantite;
        } else {
            throw new Exception("La quantité à ajouter doit être positive.");
        }
    }

    public function retirerStock($quantite)
    {
        if ($quantite > 0) {
            if ($quantite <= $this->quantiteStock) {
                $this->quantiteStock -= $quantite;
            } else {
                throw new Exception("Stock insuffisant pour retirer cette quantité.");
            }
        } else {
            throw new Exception("La quantité à retirer doit être positive.");
        }
    }

    public function afficherFiche()
    {
        echo "Produit: " . $this->nom . "\n";
        echo "Prix HT: " . number_format($this->prixHT, 2) . " EUR\n";
        echo "Prix TTC: " . number_format($this->getPrixTTC(), 2) . " EUR\n";
        echo "Quantité en stock: " . $this->quantiteStock . "\n";
        echo "TVA: " . $this->tva . "%\n";
    }
}

$p1 = new Produit("Ordinateur", 800, 10);
$p1->afficherFiche();
$p1->ajouterStock(5);
$p1->retirerStock(3);
$p1->afficherFiche();