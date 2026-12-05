<?php

    include('config.php');
    
    
    echo "PRESIDENT : ".CRYPTER("+O15ujxh"). '<br>';
    echo "CONTACT : ".CRYPTER("MoiNanou1512"). '<br>';
    echo "COMPTABILITE : ".CRYPTER("0!i]XU~8h1Z"). '<br>';
    echo "MEXEO : ".CRYPTER("Parametres12--++"). '<br>';
    
    // president : +O15ujxh
    // contact : 9E?CL+vI
    // comptabilite : 0!i]XU~8h1Z 
    function CRYPTER($data) {
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc')); // Générer un vecteur d'initialisation
        $encryptedData = openssl_encrypt($data, 'aes-256-cbc', "Theparadisegamers123--++", 0, $iv); // Crypter les données
        // Retourner les données cryptées avec le vecteur d'initialisation
        return base64_encode($encryptedData . '::' . $iv);
    }
    
    
$pass = 'MoiNanou1512';
$hash = password_hash($pass, PASSWORD_DEFAULT);
echo $hash;
    
    $siret = "902679497";
    
    
    var_dump(password_verify('MoiNanou1512!', '$2y$10$T/siz9dgJeb1uQT4oDX6P.g3mxhmY9M/fMLCqtNeYA4caT74HiZ7q'));


?>