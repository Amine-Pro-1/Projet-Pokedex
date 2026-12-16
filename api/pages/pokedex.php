<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/outils.php';

// Prépare la requête
$select = $connection->query("SELECT pokemon.pokemon_id, pokemon.pokemon_nom, pokemon.pokemon_img FROM pokemon ORDER BY pokemon.pokemon_id;");

// Envoie la requête SQL à la BDD, récupère (fetch) les résultats dans un tableau d'objets
$pokemons = $select->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pokédex</title>
    <link rel="stylesheet" href="../../public/style.css">
</head>
<body>

    <header class="entete">
        <h1>Pokédex</h1>
        <p>Les 3 Pokémon de départ de Kanto</p>
    </header>

    <main>
        <?php if (empty($pokemons)): ?>
            <p class="vide">Aucun Pokémon trouvé dans la base.</p>
        <?php else: ?>
            <ul class="liste">
                <?php foreach ($pokemons as $pokemon): ?>
                    <li>
                        <!-- Le lien envoie l'identifiant du Pokémon à la page détail : detail.php?pokemon_id=1 -->
                        <a class="carte" href="detail.php?pokemon_id=<?= (int) $pokemon->pokemon_id ?>">
                            <img width="150" src="<?= h($pokemon->pokemon_img) ?>" alt="<?= h($pokemon->pokemon_nom) ?>">
                            <h2><?= h($pokemon->pokemon_nom) ?></h2>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>

</body>
</html>
