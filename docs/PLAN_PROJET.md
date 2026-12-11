# JamHub — Plan de projet et répartition du travail

Trinôme : PAILLARD Aurélien, LABBE Mathis, LIMON Tom
Sources : cahier des charges `Projet_Laravel_PAILLARD_LABBE_LIMON.pdf` et dossier `Context/` (sujet, cours `laravel 13.pdf`, atelier `Laravel workshop.pdf`, `Context.txt`).
Échéance : présentation de 10 min, première semaine de janvier 2027 (troisième semaine pour les alternants).

---

## 1. Ce que le sujet impose, et où on en est

| Exigence (sujet + cahier des charges)                       | Comment JamHub la remplit                                | État au 11/12       |
| ----------------------------------------------------------- | -------------------------------------------------------- | ------------------- |
| Inscription + connexion                                     | Auth manuelle (`Auth::attempt`, vue en cours)            | à faire             |
| Fonctions cachées si non connecté                           | middleware `auth` + `@auth`/`@can` dans les vues         | à faire             |
| CRUD d'au moins une entité                                  | CRUD complet Jam **et** Submission                       | à faire             |
| Tables créées **uniquement par migrations** (`Context.txt`) | 3 migrations (jams, submissions, votes) + users existant | à faire             |
| Au moins 3 modèles                                          | 4 modèles : User, Jam, Submission, Vote                  | User seul           |
| MySQL                                                       | `.env` passe de `sqlite` à `mysql`                       | sqlite actuellement |
| Notions vues en cours uniquement                            | voir §2                                                  | —                   |
| Page d'accueil                                              | `Welcome.vue` (Tom) — à porter en Blade                  | fait en Vue         |

## 2. Choix techniques (pour rester dans « les notions vues en cours »)

Le dépôt est le **starter kit Laravel 13 « blank Vue »** : Inertia + Vue, **sans authentification**. Le cours conseille « no starter kit + Blade » ; l'atelier utilise le kit Vue mais écrit toutes ses pages CRUD en **Blade**. On fait donc comme l'atelier :

- **Toutes les pages en Blade** (`resources/views/...`), avec un layout en composant `<x-layout>` (`resources/views/components/layout.blade.php`, `{{ $slot }}`, `<x-slot:title>`), exactement comme dans le cours.
- **La page d'accueil `Welcome.vue` est portée en Blade** (`home.blade.php`) : on garde son HTML et son CSS (le bloc `<style scoped>` part dans `resources/css/app.css`). Sinon la barre de navigation (connexion / déconnexion / mon espace) serait à écrire deux fois, en Vue et en Blade.
- **Auth manuelle** comme dans le cours : `Auth::attempt`, `$request->session()->regenerate()`, `redirect()->intended(...)`, `back()->withErrors(...)->onlyInput('email')`, `Auth::user()` / `Auth::id()` / `Auth::check()`.
- **Routes écrites une par une** (`Route::get/post/patch/delete`), pas de `Route::resource`. Déclarer `/jams/create` **avant** `/jams/{jam}` (piège signalé dans l'atelier). Route model binding (`Jam $jam`).
- **Autorisations par Gates** (`Gate::define` dans `AppServiceProvider::boot()`, `Gate::authorize(...)` dans les contrôleurs, `@can` dans les vues). Pas de Policies : elles ne sont pas montrées en cours.
- **Validation** : `$request->validate([...])`, affichage avec `@error` / `$errors`.
- **Formulaires** : `@csrf`, `@method('PATCH')`, `@method('DELETE')`.
- **Pagination** : `simplePaginate(n)` + `->links()` si une liste devient longue.
- **Seeders/factories** : `fake()`, `User::factory(n)->create()`, `$this->call([...])`.

### Notions hors cours qu'on utilise quand même, et la justification à donner à l'oral

| Notion                                                                | Pourquoi                                                                                        |
| --------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------- |
| `->middleware('auth')` et la route nommée `->name('login')`           | exigé par notre cahier des charges ; le middleware `auth` redirige vers la route nommée `login` |
| Index unique composite `$table->unique(['user_id', 'submission_id'])` | exigé par le cahier des charges (un vote par membre et par jeu)                                 |
| `casts()` `datetime` sur `start_date` / `end_date`                    | pour comparer les dates à `now()` et calculer le statut d'une jam                               |
| `->avg('score')` sur la collection des votes                          | note moyenne demandée par le cahier des charges                                                 |
| Règles `after:start_date`, `url`, `integer`, `between:1,5`            | simples règles de `validate()` de la même famille que celles vues                               |

À éviter : FormRequest, Policies, `Route::resource`, Livewire, nouvelles pages Inertia/Vue, `@extends/@section`.

## 3. Modèle de données (migrations)

> Ordre des fichiers de migration : `users` (existe) → `jams` → `submissions` → `votes`. Les clés étrangères utilisent la syntaxe du cours : `foreignIdFor(User::class)->constrained()->cascadeOnDelete()`.

**jams**

| colonne     | type             | contrainte                                                             |
| ----------- | ---------------- | ---------------------------------------------------------------------- |
| id          | `id()`           |                                                                        |
| title       | `string(100)`    |                                                                        |
| theme       | `string(100)`    | thème imposé                                                           |
| description | `text`           |                                                                        |
| rules       | `text`, nullable | règles affichées sur la page de la jam (le cahier parle de « règles ») |
| start_date  | `dateTime`       |                                                                        |
| end_date    | `dateTime`       | > start_date (validation)                                              |
| user_id     | FK users         | organisateur, cascade                                                  |
| timestamps  |                  |                                                                        |

**submissions**

| colonne                                                        | type     | contrainte                                                             |
| -------------------------------------------------------------- | -------- | ---------------------------------------------------------------------- |
| id, title `string(100)`, description `text`, game_url `string` |          | `game_url` validé `url`                                                |
| jam_id                                                         | FK jams  | cascade                                                                |
| user_id                                                        | FK users | auteur, cascade                                                        |
| timestamps                                                     |          | `unique(['jam_id', 'user_id'])` : une soumission par membre et par jam |

**votes**

| colonne                                                  | type           | contrainte                                                  |
| -------------------------------------------------------- | -------------- | ----------------------------------------------------------- |
| id, score `unsignedTinyInteger`, comment `text` nullable |                | score 1 à 5 (validation)                                    |
| submission_id                                            | FK submissions | cascade                                                     |
| user_id                                                  | FK users       | votant, cascade                                             |
| timestamps                                               |                | `unique(['user_id', 'submission_id'])` (cahier des charges) |

**Relations Eloquent**

- `User` : `hasMany(Jam)`, `hasMany(Submission)`, `hasMany(Vote)`
- `Jam` : `belongsTo(User)` (organisateur), `hasMany(Submission)`
- `Submission` : `belongsTo(Jam)`, `belongsTo(User)`, `hasMany(Vote)`
- `Vote` : `belongsTo(Submission)`, `belongsTo(User)`

**Méthodes métier sur `Jam`** (utilisées partout, à écrire en premier) :

- `status()` → `'a_venir'` si `start_date > now()`, `'terminee'` si `end_date < now()`, sinon `'en_cours'`
- `isOpen()` → `status() === 'en_cours'`

## 4. Règles métier précisées

Le cahier des charges laisse quelques cas ouverts ; voici ce qu'on retient (à valider à trois) :

1. **Statut d'une jam** calculé à partir des dates, jamais stocké.
2. **Soumettre** : seulement si la jam est _en cours_, une seule soumission par membre et par jam. L'organisateur a le droit de participer à sa propre jam.
3. **Modifier une soumission** : seulement l'auteur, et seulement tant que `end_date` n'est pas passée.
4. **Supprimer une soumission** : l'auteur, à tout moment. Les votes partent avec (cascade).
5. **Modifier / supprimer une jam** : seulement l'organisateur. Supprimer une jam supprime ses soumissions et leurs votes (cascade) ; le formulaire affiche un avertissement.
6. **Voter** : membre connecté, pas sur sa propre soumission, une note de 1 à 5 + commentaire facultatif. S'il a déjà voté, le même formulaire **modifie** son vote (pas de doublon, cf. contrainte unique). On peut voter tant que la jam existe (pas de fenêtre de vote séparée).
7. **Note moyenne** affichée sur la fiche du jeu et dans la liste des soumissions d'une jam (« pas encore noté » si aucun vote).

### Gates (dans `AppServiceProvider::boot()`)

| Gate                | Règle                                                               |
| ------------------- | ------------------------------------------------------------------- |
| `update-jam`        | `$user->id === $jam->user_id` (sert aussi pour supprimer)           |
| `create-submission` | `$jam->isOpen()` et l'utilisateur n'a pas déjà soumis sur cette jam |
| `update-submission` | auteur **et** `$submission->jam->end_date` pas dépassée             |
| `delete-submission` | auteur                                                              |
| `vote-submission`   | `$user->id !== $submission->user_id`                                |

## 5. Pages et routes

| Méthode | URL                               | Contrôleur@méthode                          | Accès                      | Vue                                                                                                 |
| ------- | --------------------------------- | ------------------------------------------- | -------------------------- | --------------------------------------------------------------------------------------------------- |
| GET     | `/`                               | `HomeController@index`                      | public                     | `home` (portage de Welcome.vue, avec les jams en cours)                                             |
| GET     | `/register`                       | `AuthController@showRegister`               | invité                     | `auth/register`                                                                                     |
| POST    | `/register`                       | `AuthController@register`                   | invité                     |                                                                                                     |
| GET     | `/login` (`->name('login')`)      | `AuthController@showLogin`                  | invité                     | `auth/login`                                                                                        |
| POST    | `/login`                          | `AuthController@login`                      | invité                     |                                                                                                     |
| POST    | `/logout`                         | `AuthController@logout`                     | auth                       |                                                                                                     |
| GET     | `/mon-espace`                     | `DashboardController@index`                 | auth                       | `dashboard` (mes jams, mes soumissions, mes votes)                                                  |
| GET     | `/jams`                           | `JamController@index`                       | public                     | `jams/index` (3 sections : en cours / à venir / terminées)                                          |
| GET     | `/jams/create`                    | `JamController@create`                      | auth                       | `jams/create`                                                                                       |
| POST    | `/jams`                           | `JamController@store`                       | auth                       |                                                                                                     |
| GET     | `/jams/{jam}`                     | `JamController@show`                        | public                     | `jams/show` (infos, règles, dates, jeux soumis + moyennes, bouton « Soumettre mon jeu » si ouverte) |
| GET     | `/jams/{jam}/edit`                | `JamController@edit`                        | auth + `update-jam`        | `jams/edit`                                                                                         |
| PATCH   | `/jams/{jam}`                     | `JamController@update`                      | auth + `update-jam`        |                                                                                                     |
| DELETE  | `/jams/{jam}`                     | `JamController@destroy`                     | auth + `update-jam`        |                                                                                                     |
| GET     | `/jams/{jam}/submissions/create`  | `SubmissionController@create`               | auth + `create-submission` | `submissions/create`                                                                                |
| POST    | `/jams/{jam}/submissions`         | `SubmissionController@store`                | auth + `create-submission` |                                                                                                     |
| GET     | `/submissions/{submission}`       | `SubmissionController@show`                 | public                     | `submissions/show` (description, lien externe, moyenne, avis, formulaire de vote)                   |
| GET     | `/submissions/{submission}/edit`  | `SubmissionController@edit`                 | auth + `update-submission` | `submissions/edit`                                                                                  |
| PATCH   | `/submissions/{submission}`       | `SubmissionController@update`               | auth + `update-submission` |                                                                                                     |
| DELETE  | `/submissions/{submission}`       | `SubmissionController@destroy`              | auth + `delete-submission` |                                                                                                     |
| POST    | `/submissions/{submission}/votes` | `VoteController@store` (crée ou met à jour) | auth + `vote-submission`   |                                                                                                     |
| DELETE  | `/votes/{vote}`                   | `VoteController@destroy`                    | auth, auteur du vote       | (bonus)                                                                                             |

Dans `routes/web.php`, chacun écrit **dans son propre bloc commenté** (`// === Auth ===`, `// === Jams ===`, `// === Soumissions & votes ===`) pour limiter les conflits Git.

## 6. Jeu de données (seeders)

`DatabaseSeeder` appelle dans l'ordre : `UserSeeder` → `JamSeeder` → `SubmissionSeeder` → `VoteSeeder`.

- **Users** : 3 comptes de démo à mot de passe connu (`demo1@jamhub.test`, `demo2@jamhub.test`, `demo3@jamhub.test`, mot de passe `password`) + 10 comptes `fake()`.
- **Jams** : 6 jams aux dates relatives à `now()` : 2 terminées, 2 en cours, 2 à venir (pour que la démo marche quel que soit le jour de la présentation).
- **Submissions** : 3 à 5 par jam en cours ou terminée, auteurs différents (respecte l'unicité jam/user).
- **Votes** : quelques votes par soumission, jamais par l'auteur, jamais deux fois par le même membre.

Commande de remise à zéro avant chaque démo : `php artisan migrate:fresh --seed`.

---

## 7. Répartition en 3 lots

Découpage **vertical** : chacun possède une partie de bout en bout (migration → modèle → contrôleur → vues → gates → seeder). Ça limite les conflits et chacun peut présenter « sa » partie à l'oral.

### Étape 0 — Socle commun (ensemble, une séance, une seule personne commite)

À faire **avant** de se séparer, sinon personne ne peut avancer :

- [ ] `.env` / `.env.example` en MySQL (`DB_CONNECTION=mysql`, base `jamhub`), chacun crée la base en local
- [ ] Les 3 migrations (jams, submissions, votes) et les 4 modèles avec `$fillable`, relations et `Jam::status()` / `isOpen()`
- [ ] `resources/views/components/layout.blade.php` minimal (head + `@vite` + `{{ $slot }}`) et une barre de nav vide
- [ ] `routes/web.php` avec les 3 blocs commentés vides
- [ ] `php artisan migrate` passe chez les trois

### Lot 1 — Socle, authentification, accueil, espace perso — proposé : **Tom LIMON** (continuité avec la page d'accueil)

- [ ] Porter `Welcome.vue` en `home.blade.php` + CSS dans `resources/css/app.css` ; supprimer la route Inertia
- [ ] Layout `<x-layout>` complet : nav avec « Les jams », et selon `@auth` : « Créer une jam », « Mon espace », « Déconnexion » / sinon « Connexion », « Inscription »
- [ ] `AuthController` : inscription (validation `name`, `email` unique, `password` min:8 `confirmed`), connexion `Auth::attempt`, déconnexion (`Auth::logout`, `invalidate`, `regenerateToken`)
- [ ] Vues `auth/login`, `auth/register` avec erreurs `@error`
- [ ] `HomeController` : la section « Le tableau des jams » affiche les jams **en cours** (au lieu de l'état vide)
- [ ] `DashboardController` + `dashboard.blade.php` : mes jams organisées, mes participations (avec lien modifier/supprimer), mes votes
- [ ] `UserSeeder` (comptes démo) + orchestration de `DatabaseSeeder`
- [ ] README : installation pas à pas (composer, npm, `.env`, MySQL, `migrate:fresh --seed`, comptes démo)

### Lot 2 — Game Jams — proposé : **Mathis LABBE**

- [ ] `JamController` complet (index, show, create, store, edit, update, destroy)
- [ ] `jams/index` : trois sections « En cours », « À venir », « Terminées » (tri par dates), badge de statut
- [ ] `jams/show` : thème, description, règles, dates, organisateur, liste des jeux soumis avec leur note moyenne, bouton « Soumettre mon jeu » (`@can('create-submission', $jam)`), boutons modifier/supprimer (`@can('update-jam', $jam)`)
- [ ] `jams/create` et `jams/edit` (un formulaire partagé en composant `<x-jam-form>` si on veut), validation (`required`, `max`, `date`, `after:start_date`)
- [ ] Gate `update-jam`, `Gate::authorize` dans edit/update/destroy
- [ ] Suppression avec avertissement « supprime aussi les soumissions »
- [ ] `JamFactory` + `JamSeeder` (2 terminées / 2 en cours / 2 à venir)
- [ ] Bonus si le temps le permet : recherche par titre/thème sur `/jams`

### Lot 3 — Soumissions et votes — proposé : **Aurélien PAILLARD**

- [ ] `SubmissionController` : create/store (jam ouverte, une seule par membre), show, edit/update (avant la fin de la jam), destroy
- [ ] `submissions/show` : titre, auteur, jam d'origine, description, bouton « Jouer » (lien externe `game_url`, `target="_blank" rel="noopener"`), note moyenne, liste des avis
- [ ] Formulaire de vote sur la fiche (note 1 à 5 + commentaire), prérempli si l'utilisateur a déjà voté ; masqué pour l'auteur et pour les visiteurs (lien « Connecte-toi pour voter »)
- [ ] `VoteController@store` : crée ou met à jour le vote ; `destroy` en bonus
- [ ] Gates `create-submission`, `update-submission`, `delete-submission`, `vote-submission`
- [ ] Validation : `title` `required|max:100`, `game_url` `required|url`, `score` `required|integer|between:1,5`, `comment` `nullable|max:1000`
- [ ] `SubmissionFactory`, `VoteFactory`, `SubmissionSeeder`, `VoteSeeder` (sans auto-vote ni doublon)

> Les noms sont une proposition : l'important est qu'un lot = une personne. Le lot 3 est un peu plus dense en règles métier, le lot 1 en mise en page ; si quelqu'un finit tôt, il prend les bonus ou la relecture.

### Dépendances entre lots

- Lots 2 et 3 utilisent le layout du lot 1 : tant qu'il n'est pas fini, le layout minimal de l'étape 0 suffit.
- `jams/show` (lot 2) affiche la liste des soumissions et le bouton « Soumettre » qui pointe vers les routes du lot 3 : se mettre d'accord sur les URL du §5 (déjà fixées).
- `mon-espace` (lot 1) lit les soumissions et votes : il n'a besoin que des modèles de l'étape 0.

## 8. Organisation Git

- Une branche par lot : `feature/auth-accueil`, `feature/jams`, `feature/soumissions-votes`. Pull request vers `main`, relue par un des deux autres.
- `git pull origin main` au début de chaque séance.
- Fichiers partagés, sources de conflits : `routes/web.php` (chacun dans son bloc), `AppServiceProvider.php` (Gates : chacun ses lignes, regroupées par lot), `DatabaseSeeder.php` (lot 1 seulement).
- Ne pas commiter `.env` (déjà ignoré).

## 9. Calendrier

| Période                    | Objectif                                                                                                                               |
| -------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| 11 → 13 déc.               | Étape 0 terminée et poussée sur `main`                                                                                                 |
| 14 → 20 déc.               | Chaque lot : contrôleur + vues + validation fonctionnels                                                                               |
| 21 déc. → 1er janv.        | Gates, seeders, finitions, fusion des 3 branches, tests manuels croisés (chacun teste le lot d'un autre avec la check-list ci-dessous) |
| Semaine de la présentation | `migrate:fresh --seed` sur la machine de démo, deux répétitions chronométrées                                                          |

### Check-list de recette (à dérouler avant la soutenance)

- [ ] Visiteur : voit les jams par statut, une jam, une fiche de jeu avec la moyenne ; ne voit aucun bouton créer/modifier/voter
- [ ] Visiteur qui tape `/jams/create` à la main → redirigé vers `/login`
- [ ] Inscription puis connexion / déconnexion ; erreurs affichées sur formulaire invalide
- [ ] Membre : crée une jam, la modifie, la supprime ; ne peut pas modifier celle d'un autre (403 en tapant l'URL)
- [ ] Soumet sur une jam en cours ; impossible sur une jam à venir ou terminée ; impossible deux fois
- [ ] Modifie sa soumission avant la fin ; refusé après la fin ; la supprime
- [ ] Vote sur le jeu d'un autre ; revoter modifie la note ; impossible sur son propre jeu
- [ ] Mon espace liste bien jams, participations et votes

## 10. Présentation (10 min)

1. **Tom** (≈3 min) : le concept, la base de données (schéma des 4 tables et relations), l'inscription/connexion, la protection par middleware.
2. **Mathis** (≈3 min) : démo du CRUD des jams, les statuts calculés, la Gate `update-jam` (tentative de modification d'une jam d'un autre → 403).
3. **Aurélien** (≈3 min) : démo d'une soumission puis d'un vote, les règles (date limite, pas d'auto-vote, unicité), la note moyenne.
4. **1 min** : notions hors cours utilisées et pourquoi (tableau du §2), pistes d'amélioration.
