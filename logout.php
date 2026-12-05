<?php
// logout.php

// Vérifier que c'est une requête POST
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo "Méthode non autorisée.";
    exit;
}

session_start();

// Supprimer toutes les variables de session
$_SESSION = [];

// Détruire le cookie de session si présent
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), 
        '', 
        time() - 42000,
        $params["path"], 
        $params["domain"], 
        $params["secure"], 
        $params["httponly"]
    );
}

// Détruire la session
session_destroy();

echo "success";
?>
