# JamHub

Plateforme d'organisation et de participation à des Game Jams — projet Laravel + MySQL.
Trinôme : PAILLARD Aurélien, LABBE Mathis, LIMON Tom.

- Cahier des charges : [`Projet_Laravel_PAILLARD_LABBE_LIMON.pdf`](Projet_Laravel_PAILLARD_LABBE_LIMON.pdf)
- Sujet et supports de cours : [`Context/`](Context/)
- **Plan détaillé (base de données, règles métier, routes, Gates, seeders, calendrier) : [`docs/PLAN_PROJET.md`](docs/PLAN_PROJET.md)**

## Qui fait quoi

|     | Lot                                                                                                                               | Responsable                  | Détail                                                                                                                                  |
| --- | --------------------------------------------------------------------------------------------------------------------------------- | ---------------------------- | --------------------------------------------------------------------------------------------------------------------------------------- |
| 0   | Socle commun : MySQL, migrations jams/submissions/votes, 4 modèles + relations, layout minimal                                    | **les trois, en une séance** | [§7 Étape 0](docs/PLAN_PROJET.md#étape-0--socle-commun-ensemble-une-séance-une-seule-personne-commite)                                  |
| 1   | Layout `<x-layout>`, accueil en Blade, inscription / connexion / déconnexion, « Mon espace », comptes démo, README d'installation | **Tom LIMON**                | [§7 Lot 1](docs/PLAN_PROJET.md#lot-1--socle-authentification-accueil-espace-perso--proposé--tom-limon-continuité-avec-la-page-daccueil) |
| 2   | Game Jams : CRUD complet, liste par statut, page détail, Gate `update-jam`, `JamSeeder`                                           | **Mathis LABBE**             | [§7 Lot 2](docs/PLAN_PROJET.md#lot-2--game-jams--proposé--mathis-labbe)                                                                 |
| 3   | Soumissions (CRUD) et votes, fiche du jeu, note moyenne, Gates soumission/vote, seeders                                           | **Aurélien PAILLARD**        | [§7 Lot 3](docs/PLAN_PROJET.md#lot-3--soumissions-et-votes--proposé--aurélien-paillard)                                                 |

Chaque lot a sa check-list détaillée dans le plan : cochez les cases (`- [x]`) au fur et à mesure et poussez, ça sert de suivi d'avancement.

## Règles d'équipe

- **Pages en Blade, pas de nouvelle page Vue/Inertia.** Rester sur les notions du cours (routes une par une, Gates, `$request->validate`, `<x-layout>`). Les exceptions autorisées et leur justification sont dans le [§2 du plan](docs/PLAN_PROJET.md#2-choix-techniques-pour-rester-dans--les-notions-vues-en-cours-).
- **Tables créées uniquement par migrations.**
- Une branche par lot (`feature/auth-accueil`, `feature/jams`, `feature/soumissions-votes`), pull request vers `main` relue par un autre membre.
- `git pull origin main` en début de séance.
- Fichiers partagés : dans `routes/web.php` et `AppServiceProvider.php`, chacun écrit uniquement dans le bloc commenté de son lot.

## Calendrier

| Période                  | Objectif                                                                          |
| ------------------------ | --------------------------------------------------------------------------------- |
| 11 → 13 déc.             | Étape 0 sur `main`                                                                |
| 14 → 20 déc.             | Contrôleurs + vues + validation de chaque lot                                     |
| 21 déc. → 1er janv.      | Gates, seeders, fusion, tests croisés (check-list §9 du plan)                     |
| Semaine de la soutenance | `php artisan migrate:fresh --seed`, deux répétitions de la présentation de 10 min |

## Installation (sera complétée par le lot 1)

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# créer la base MySQL « jamhub » puis renseigner DB_* dans .env
php artisan migrate:fresh --seed
composer run dev
```
