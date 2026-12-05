<?php



include('config.php');

// Connexion
$conn = new mysqli($host, $user, $password, $dbname);

// Vérification
if ($conn->connect_error) {
    die("Échec de connexion : " . $conn->connect_error);
}

// Exemple : création de table
$sql = "CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'users' créée avec succès";
} else {
    echo "Erreur : " . $conn->error;
}

$conn->close();
?>
