<?php

// Protège l'affichage des textes venant de la base (évite d'injecter du HTML)
function h($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

// Nombre au format français : "6.90" devient "6,9"
function nombre_fr($nombre)
{
    return rtrim(rtrim(number_format((float) $nombre, 2, ',', ' '), '0'), ',');
}

// Nom de type simplifié pour la couleur CSS : "Plante" devient "plante"
function classe_type($nom)
{
    return preg_replace('/[^a-z]/', '', strtolower(strtr((string) $nom, 'éèêëàâîïôûùç', 'eeeeaaiiouuc')));
}
