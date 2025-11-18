<?php

require_once __DIR__ . '/vendor/autoload.php';

use MonApp\Models\User;
use MonApp\Controllers\UserController;

$user = new User('Jean');  // Pas besoin de require !\n";
$controller = new UserController();

// Appel des méthodes

$user->afficher();
$controller->index();

// avec l'instruction use

use MonApp\Models\User as UserModel;
use MonApp\Controllers\UserController as UserCtrl;

$user2 = new UserModel("Marie");
$controller2 = new UserCtrl();

$user2->afficher();
$controller2->index();