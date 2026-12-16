<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/outils.php';

// Récupère l'identifiant du Pokémon dans l'adresse : detail.php?pokemon_id=1
// (on vérifie que ce sont bien des chiffres : une adresse tapée à la main peut contenir n'importe quoi)
$id = isset($_GET['pokemon_id']) && is_string($_GET['pokemon_id']) && ctype_digit($_GET['pokemon_id']) ? (int) $_GET['pokemon_id'] : 0;

$pokemon = null;
$types = [];

if ($id > 0) {
    // Prépare la requête : :id est un paramètre, sa valeur est envoyée séparément (protège des injections SQL)
    $stmt = $connection->prepare(
        "SELECT pokemon.*, stats.stats_pv, stats.stats_attaque, stats.stats_defense,
                stats.stats_attaque_speciale, stats.stats_defense_speciale, stats.stats_vitesse
         FROM pokemon
         JOIN stats ON stats.stats_id = pokemon.stats_id
         WHERE pokemon.pokemon_id = :id;"
    );
    // Associe la valeur de l'adresse au paramètre :id (nombre entier)
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    // Récupère (fetch) les résultats dans un tableau d'objets
    $pokemons = $stmt->fetchAll(PDO::FETCH_OBJ);

    // Si l'identifiant n'existe pas dans la base, le tableau est vide : on garde $pokemon à null
    if (count($pokemons) > 0) {
        $pokemon = $pokemons[0];

        // Deuxième requête : les types du Pokémon (table d'association pokemon - type)
        $stmtTypes = $connection->prepare(
            "SELECT type.type_nom
             FROM assoc_pokemon_type
             JOIN type ON type.type_id = assoc_pokemon_type.type_id
             WHERE assoc_pokemon_type.pokemon_id = :id
             ORDER BY type.type_id;"
        );
        $stmtTypes->bindValue(':id', $id, PDO::PARAM_INT);
        $stmtTypes->execute();
        $types = $stmtTypes->fetchAll(PDO::FETCH_COLUMN);
    }
}

if ($pokemon === null) {
    // Pokémon introuvable (adresse tapée à la main, identifiant faux ou absent) : on répond "404 Not Found"
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pokemon === null ? 'Pokémon introuvable' : h($pokemon->pokemon_nom) ?> - Pokédex</title>
    <link rel="stylesheet" href="../../public/style.css">
</head>
<body>

    <nav class="barre">
        <a href="pokedex.php">Retour au Pokédex</a>
    </nav>

    <main>
        <?php if ($pokemon === null): ?>
            <p class="vide">Ce Pokémon n'existe pas. Choisis un Pokémon depuis le Pokédex.</p>
        <?php else: ?>
            <article class="fiche">
                <img src="<?= h($pokemon->pokemon_img) ?>" width="300" alt="<?= h($pokemon->pokemon_nom) ?>">

                <div class="infos">
                    <h1><?= h($pokemon->pokemon_nom) ?></h1>

                    <p class="types">
                        <?php foreach ($types as $type): ?>
                            <span class="type type-<?= h(classe_type($type)) ?>"><?= h($type) ?></span>
                        <?php endforeach; ?>
                    </p>

                    <p class="description"><?= h($pokemon->pokemon_description) ?></p>

                    <dl class="details">
                        <dt>Taille</dt>
                        <dd><?= h(nombre_fr($pokemon->pokemon_taille)) ?> m</dd>

                        <dt>Poids</dt>
                        <dd><?= h(nombre_fr($pokemon->pokemon_poids)) ?> kg</dd>
                    </dl>

                    <h2>Statistiques</h2>
                    <dl class="details">
                        <dt>PV</dt>
                        <dd><?= h($pokemon->stats_pv) ?></dd>

                        <dt>Attaque</dt>
                        <dd><?= h($pokemon->stats_attaque) ?></dd>

                        <dt>Défense</dt>
                        <dd><?= h($pokemon->stats_defense) ?></dd>

                        <dt>Attaque spéciale</dt>
                        <dd><?= h($pokemon->stats_attaque_speciale) ?></dd>

                        <dt>Défense spéciale</dt>
                        <dd><?= h($pokemon->stats_defense_speciale) ?></dd>

                        <dt>Vitesse</dt>
                        <dd><?= h($pokemon->stats_vitesse) ?></dd>
                    </dl>
                </div>
            </article>
        <?php endif; ?>
    </main>

</body>
</html>
