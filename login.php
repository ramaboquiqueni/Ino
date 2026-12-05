<?php
include_once("config.php"); // contient $host, $dbname, $username, $password

// Vérifier que c'est une requête POST
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo "Méthode non autorisée.";
    exit;
}


session_start();

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Erreur serveur, veuillez réessayer.";
    exit;
}

$EMAIL = trim($_POST['EMAIL'] ?? '');
$PASSWORD = trim($_POST['PASSWORD'] ?? '');

if(empty($EMAIL) || empty($PASSWORD)){
    echo "L'email ou le mot de passe ne peuvent pas être vides.";
    exit;
}

if(!filter_var($EMAIL, FILTER_VALIDATE_EMAIL)){
    echo "L'email n'est pas valide.";
    exit;
}

// Récupérer l'utilisateur
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE EMAIL = ?");
$stmt->execute([$EMAIL]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user && password_verify($PASSWORD, $user['MOT DE PASSE'])){
    // Mot de passe correct -> créer la session
    session_regenerate_id(true); // Sécurité : nouvelle session ID
    $_SESSION['ID'] = $user['ID'];
    $_SESSION['EMAIL'] = $user['EMAIL'];
    $_SESSION['NOM'] = $user['NOM'];
    $_SESSION['PRENOM'] = $user['PRENOM'];
    // $_SESSION['SIRET'] = $user['SIRET'];
    $_SESSION['EMAIL'] = $user['EMAIL'];
    $_SESSION['ROLE'] = $user['TYPE'];
    $_SESSION['DATE_CONNEXION'] = date('Y-m-d H:i:s');

    echo "success";
} else {
    // Message générique pour sécurité
    echo "Email ou mot de passe incorrect.";
}
?>
