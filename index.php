<?php
// Redirige vers la page d'accueil (vitrine) quand on ouvre le dossier du projet en local (WAMP)
header('Location: ' . rtrim(str_replace(' ', '%20', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/api/pages/pokedex.php');
exit();
