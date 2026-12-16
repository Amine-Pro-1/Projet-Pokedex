<?php

// Dossier racine du projet (2 niveaux au-dessus de api/config)
$racine = dirname(__DIR__, 2);
$autoload = $racine . '/vendor/autoload.php';

// En local : on charge les variables du fichier .env
// Sur Vercel : il n'y a pas de fichier .env, les variables viennent des "Environment Variables" du projet Vercel
if (file_exists($autoload) && file_exists($racine . '/.env')) {
    require_once $autoload;
    // Charge les variables du fichier .env
    $dotenv = Dotenv\Dotenv::createImmutable($racine);
    $dotenv->load();
}

// Lit une variable d'environnement (fichier .env en local, réglages Vercel en ligne)
function env($cle)
{
    return $_ENV[$cle] ?? $_SERVER[$cle] ?? getenv($cle);
}

// Vérifie que toutes les variables nécessaires existent (affiche seulement leur nom, jamais leur valeur)
foreach (['DB_HOST', 'DB_PORT', 'DB_USERNAME', 'DB_PASSWORD', 'DB_NAME'] as $cle) {
    if (!env($cle)) {
        http_response_code(500);
        die("Variable d'environnement manquante : " . $cle);
    }
}

try {

    // mysql => indique le moteur de la BDD
    // host / port => adresse du serveur, dbname => nom de la base de données
    $dsn = "mysql:host=" . env('DB_HOST') . ";port=" . env('DB_PORT') . ";dbname=" . env('DB_NAME');
    // Utilisateur et mot de passe avec lesquels se connecter à la BDD
    $username = env('DB_USERNAME');
    $password = env('DB_PASSWORD');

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
    http_response_code(500);
    echo "Connexion à la base de données impossible.";
    // Le détail de l'erreur n'est affiché qu'en local, jamais sur le site en ligne (il peut contenir l'identifiant)
    if (!env('VERCEL')) {
        echo " " . $e->getMessage();
    }
    die();
}
