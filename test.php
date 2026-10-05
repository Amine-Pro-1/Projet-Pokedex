<?php
try {

    $dsn = "mysql:host=VOTRE_HOTE;port=4000;dbname=amine_pokedex_bdd";
    $username = "VOTRE_UTILISATEUR";
    $password = "VOTRE_MOT_DE_PASSE";

    $options = [
        # Disable SSL certificate verification
        PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
        # Activate SSL connection
        PDO::MYSQL_ATTR_SSL_CA => true,
        # Affiche les erreurs PDO sous forme d'exceptions
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ];

    $connection = new PDO($dsn, $username, $password, $options);

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    die();
}
?>