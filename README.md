# 🔴 Projet Pokédex

> **Un site vitrine moderne et accessible dédié aux Pokémon de légende.**

## 📌 À propos du projet

**Pokédex** est un projet de site vitrine conçu pour présenter de manière simple, fluide et interactive les **3 Pokémon de départ (starters)** emblématiques de la toute première génération.

Que vous soyez un passionné nostalgique ou un curieux découvrant l'univers Pokémon, ce Pokédex personnalisé réunit les informations essentielles sur ces créatures mythiques en un seul endroit.

---

## ⚡ De quoi parle ce projet ?

Le site met en valeur les 3 starters incontournables de la région de Kanto :

1. **🌱 Bulbizarre** (*Bulbasaur*) — Le Pokémon Grain (Type Plante / Poison)
2. **🔥 Salamèche** (*Charmander*) — Le Pokémon Lézard (Type Feu)
3. **💧 Carapuce** (*Squirtle*) — Le Pokémon Minitortue (Type Eau)

Chaque fiche Pokémon propose un aperçu visuel élégant avec ses caractéristiques principales (type, statistiques, description).

---

## 🎯 Objectifs principaux

* **Présentation claire :** Mettre en avant les visuels et spécificités de chaque starter.
* **Expérience fluide :** Offrir une navigation intuitive et un design épuré (*Responsive Design*).
* **Projet vitrine :** Servir de démonstration technique simple et efficace.

---

# Installation

```bash
git clone https://github.com/Amine-Pro-1/Projet-Pokedex.git
```

- Installer les dépendances : `composer install`
- Créer un fichier `.env` à la racine avec les variables `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD` et `DB_NAME` (modèle fourni dans `.env.example`).
- Créer la base : exécuter `sql/amine_pokedex_bdd.sql` (base, tables et données), puis mettre `DB_NAME=amine_pokedex_bdd` dans le `.env`.
- Ouvrir le dossier du projet dans le navigateur (par exemple avec WAMP) : il redirige vers la liste des Pokémon.

---

## Organisation du projet

```
Projet-Pokedex/
├── api/
│   ├── config/
│   │   ├── database.php   # connexion à la base (PDO, variables du .env)
│   │   └── outils.php     # petites fonctions utiles (affichage sécurisé, nombres)
│   ├── pages/
│   │   ├── pokedex.php    # liste des Pokémon (image + nom cliquables)
│   │   └── detail.php     # fiche d'un Pokémon (detail.php?pokemon_id=1)
│   └── index.php          # redirection vers pages/pokedex.php
├── public/
│   └── style.css          # mise en forme
├── sql/
│   └── amine_pokedex_bdd.sql  # création de la base et données
├── index.php              # redirection quand on ouvre le dossier en local
├── vercel.json            # configuration du déploiement Vercel
├── composer.json
└── .env                   # identifiants de la base (jamais envoyé sur GitHub)
```

---

## Déploiement sur Vercel

Le projet est en ligne sur [Vercel](https://vercel.com) : https://projet-pokedex-six.vercel.app Le fichier `vercel.json` indique à Vercel d'exécuter les fichiers PHP du dossier `api/` (runtime `vercel-php@0.7.4`, PHP 8.3), de rediriger l'adresse `/` vers la page d'accueil et de servir les fichiers du dossier `public/`.

1. Envoyer le projet sur GitHub (`git push`). Le fichier `.env` ne doit **pas** être envoyé : il est dans le `.gitignore`. Vérifier avec `git ls-files .env`, qui ne doit rien afficher.
2. Sur Vercel : **Add New > Project**, importer le dépôt GitHub, laisser **Framework Preset** sur **Other**.
3. Dans **Settings > Environment Variables**, créer les 5 variables du fichier `.env` avec les mêmes noms et les mêmes valeurs : `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD`, `DB_NAME`.
4. Lancer (ou relancer) le déploiement : **Deployments > Redeploy**. L'adresse du site est de la forme `https://nom-du-projet.vercel.app`.
5. Si la page affiche « Connexion à la base de données impossible », vérifier les variables à l'étape 3 et la liste des adresses IP autorisées du cluster sur TiDB Cloud.

## Compte rendu

Le contexte, la démarche et le bilan sont présentés sur [mhidaoui.fr](https://mhidaoui.fr).
