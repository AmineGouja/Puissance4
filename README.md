# Puissance 4 Web

Projet universitaire de programmation web realise a l'Universite Sorbonne Paris Nord dans le cadre de l'annee 2024-2025.

L'objectif etait de concevoir une application web complete, interactive et multi-utilisateur en combinant HTML, CSS, JavaScript et PHP. J'ai choisi de developper un **Puissance 4 jouable dans le navigateur**, avec gestion des tours, verification de victoire et partage d'un etat de partie entre plusieurs clients.

## Ce Que Ce Projet Demontre

- Capacite a realiser un projet web full stack simple de bout en bout
- Mise en place d'interactions client-serveur avec PHP
- Gestion d'un etat partage sans base de donnees, via un fichier JSON
- Implementation d'une logique de jeu complete: tours, gravite des jetons, victoire, match nul, relance
- Integration front-end sobre et fonctionnelle avec HTML, CSS et JavaScript natif

## Fonctionnalites

- Page d'accueil avec acces au jeu
- Choix du camp joueur rouge ou joueur jaune
- Plateau interactif cliquable dans le navigateur
- Synchronisation de la partie entre plusieurs fenetres ou clients
- Detection automatique du gagnant
- Gestion du match nul
- Bouton pour relancer une nouvelle partie

## Stack Technique

- **Front-end**: HTML, CSS, JavaScript
- **Back-end**: PHP
- **Stockage de l'etat**: JSON
- **Execution locale**: serveur Apache via XAMPP ou environnement PHP local

## Architecture Du Projet

```text
.
|-- pageAccueil.html
|-- style_pageAccueil.css
|-- Puissance4/
|   |-- choixJoueur.php
|   |-- puissance4.php
|   |-- jouer.php
|   |-- newPartie.php
|   |-- puissance4.js
|   |-- style_choixJoueur.css
|   |-- style_puissance4.css
|   `-- puissance4.json
`-- Projet_prog_web.pdf
```

## Lancer Le Projet En Local

1. Installer un environnement PHP local, par exemple **XAMPP**.
2. Placer le dossier du projet dans le repertoire `htdocs`.
3. Demarrer Apache.
4. Ouvrir dans le navigateur:

```text
http://localhost/Puissance4/pageAccueil.html
```

## Points Techniques Interessants

- Le fichier `jouer.php` applique les regles du jeu et met a jour l'etat global.
- Le fichier `puissance4.php` genere l'interface de partie a partir du JSON partage.
- Le script `puissance4.js` envoie les coups en `fetch` et recharge regulierement la page pour refleter les actions de l'autre joueur.
- Le fichier `puissance4.json` sert de stockage persistant simple pour conserver le plateau, le joueur courant et l'etat de la partie.

## Limites Actuelles

- Une seule partie partagee a la fois
- Pas d'authentification ni de gestion de sessions
- Stockage fichier adapte a un projet pedagogique, mais pas a une application de production

## Pistes D'Amelioration

- Ajouter une vraie gestion de sessions par joueur
- Permettre plusieurs parties simultanees
- Remplacer le stockage JSON par une base de donnees
- Ameliorer l'experience utilisateur avec un rafraichissement plus fin ou du temps reel

## A Propos

Ce projet illustre ma capacite a transformer un besoin de cours en une application web fonctionnelle, avec une logique metier claire, des interactions client-serveur concretes et une structure de projet simple mais lisible.
