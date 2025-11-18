<?php

namespace MonApp\Model;

class User
{
    private $nom;
    public function __construct($nom)
    {
        $this->nom = $nom;
    }
    public function afficher()
    {
        echo "👤 Modèle User : " . $this->nom;
    }
}

namespace MonApp\Controller;

class UserController
{
    public function index()
    {
        echo "📋 Liste des utilisateurs";
    }
}

// Utilisation des classes avec leurs namespaces complets

$user = new \MonApp\Model\User("Jean");
$controller = new \MonApp\Controller\UserController();

// Appel des méthodes

$user->afficher();
$controller->index();

// avec l'instruction use

use MonApp\Model\User as UserModel;
use MonApp\Controller\UserController as UserCtrl;

$user2 = new UserModel("Marie");
$controller2 = new UserCtrl();

$user2->afficher();
$controller2->index();