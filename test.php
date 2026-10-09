<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load environment variables from .env file
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

try {

    $dsn = "mysql:host=" . $_ENV['DB_HOST'] . ";port=" . $_ENV['DB_PORT'] . ";dbname=" . $_ENV['DB_NAME'];
    $username = $_ENV['DB_USERNAME'];
    $password = $_ENV['DB_PASSWORD'];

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

// Exécute la requête qui récupère toutes les lignes de la table "pokemon"
$select = $connection->query("SELECT * FROM pokemon");
// Récupère toutes les lignes sous forme de tableau associatif (colonne => valeur)
$pokemons = $select->fetchAll(PDO::FETCH_ASSOC);

// Affiche le contenu du tableau (type et valeurs) pour vérifier les données
///var_dump($pokemons);

// Ajoute un retour à la ligne HTML après l'affichage
///echo "<br>";

echo "<img width='500' src='" . $pokemons[0]['pokemon_img'] . "'>";

?>