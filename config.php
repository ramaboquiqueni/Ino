<?php

    define('MYSQL_HOST','localhost');
    define('MYSQL_USERNAME','username');
    define('MYSQL_DATABASE','database');
    define('MYSQL_PASSWORD','pass');
    
    $host = MYSQL_HOST;
    $dbname = MYSQL_DATABASE;
    $username = MYSQL_USERNAME;
    $password = MYSQL_PASSWORD;
    
    $LOGO = "assets/images/logos/logo.png";
    
    $BOITE_MAIL_CONTACT = 'contact@test.re';
    $BOITE_MAIL_COMPTABILITE = 'comptabilite@test.re';
    $BOITE_MAIL_PRESIDENT = 'contact@test.re';
    $BOITE_MAIL_DEVELOPPEUR = 'contact@test.re';


    // DETAILS INFORMATIONS CLIENT UTILISATEURS
    // DETAILS INFORMATIONS CLIENT UTILISATEURS
    
    $INFORMATIONS_CLIENT = array(
        "ID" => 101, // ID UNIQUE DU CLIENT
        "RAISON_SOCIAL" => "SCTE", // RAISON SOCIAL DU CLIENT
        "NOM" => "DOE", // NOM DE FAMILLE DU CONTACT CLIENT
        "PRENOM" => "JOHN", // PRENOM DU CONTACT CLIENT
        "EMAIL" => "john.doe@example.com",  // EMAIL DU CONTACT CLIENT
        "TELEPHONE" => "+1234567890", // TELEPHONE DU CONTACT CLIENT
        "ADRESSE" => array( // ADRESSE DU CLIENT
            "LIGNE_1" => "123 MAIN ST",
            "LIGNE_2" => "BAT ETGA",
            "LIGNE_3" => "APPT",
            "VILLE" => "VILLE",
            "PAYS" => "FRANCE",
            "CODE_POSTAL" => "12345"
        ),
        "TYPE" => "PRO" // TYPE DU CLIENT
    );
    
    // 🔧 Définir le fuseau horaire local (La Réunion)
    date_default_timezone_set('Indian/Reunion');

    // ✅ Sécuriser l'encodage (important pour la conformité)
    if (!mb_internal_encoding('UTF-8')) {
        mb_internal_encoding('UTF-8');
    }

    
    // FIN DES DETAILS INFORMATIONS CLIENT UTILISATEURS
    // FIN DES DETAILS INFORMATIONS CLIENT UTILISATEURS
    

?>