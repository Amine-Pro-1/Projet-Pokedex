<?php
// Redirige vers la page d'accueil (vitrine), en gardant le dossier courant (fonctionne en local et sur Vercel)
header('Location: ' . rtrim(str_replace(' ', '%20', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/pages/pokedex.php');
exit();
