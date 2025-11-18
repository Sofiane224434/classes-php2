<?php

class Utilisateur
{
    private static $compteur = 0;
    private $nom;
    private $id;

    public function __construct($nom)
    {
        self::$compteur++;
        $this->id = self::$compteur;
        $this->nom = $nom;
        echo "✅ Utilisateur #" . $this->id . " créé : " . $this->nom . "\n";
    }

    public static function getNombreUtilisateurs()
    {
        return self::$compteur;
    }

    public function afficher()
    {
        echo "👤 User #" . $this->id . " : " . $this->nom . "\n";
    }
}

// Création des utilisateurs
$utilisateur1 = new Utilisateur("Alice");
$utilisateur2 = new Utilisateur("Bob");

// Test des méthodes
$utilisateur1->afficher();
$utilisateur2->afficher();
echo "📊 Nombre total d'utilisateurs : " . Utilisateur::getNombreUtilisateurs() . "\n";