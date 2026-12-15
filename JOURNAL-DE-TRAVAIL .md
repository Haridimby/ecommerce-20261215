# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe |P19 |
| Date du TD | 15/12/2026|
| Dépôt Git (URL) |  https://github.com/Haridimby/ecommerce-20261215.git|
| Branche rendue | `main` |
| Dernier commit rendu (hash) | |
| Lien vers le dépôt public ou accès donné à l'enseignant |https://github.com/Haridimby/ecommerce-20261215.git |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 |RAKOTOMALALA |Haridimby Fortunat |Etu004957 | fortunatrakotomalala17@gmail.com | Haridimby|
| 2 | ANDRIANIRINA | Mikajy Valiiniavo | ETU004910 | sh4re4ble@gmail.com | Mikajy sh4re4ble@gmail.com |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | ETU004957| | faiT |Structure DU PROJET |
| 1 | Table `categorie`, menu issu de la base | | | à faire | |
| 2 | Table `produit`, liste des produits d'une catégorie | | | à faire | |
| 3 | Fiche produit | | | à faire | |
| 4 | Backoffice : ajout et liste | | | à faire | |
| 5 | Backoffice : modification | | | à faire | |
| 6 | Backoffice : suppression, photos multiples | | | à faire | |
| 7 | CRUD catégorie, validations | | | à faire | |

### 2.1 TODO détaillé par étape

Cocher `[x]` chaque case terminée, faire un commit à chaque case cochée (format `[etape-N] description courte`) et renseigner **Qui** et **Commit**.

#### Étape 0 : mise en place technique (3 pts avec la séparation layout/header/footer)

| ✔ | Tâche | Qui | Statut | Commit | Remarque |
|---|---|---|---|---|---|
| [ ] | Dépôt Git créé et partagé avec l'enseignant | | à faire | | |
| [ ] | FlightPHP installé (`composer require flightphp/core`), serveur lancé (`php -S localhost:8000 -t public`) | | à faire | | |
| [ ] | Structure en place : `public/`, `app/views`, `app/models`, `data/`, `sql/` | | à faire | | |
| [x] | Dossier `assets/` du template copié dans `public/assets/` | Mikajy Valiiniavo | terminé | `e776ca1` | |
| [x] | `layout.php`, `partials/header.php`, `partials/footer.php` créés à partir de `index.html` | Mikajy Valiiniavo | terminé | `e776ca1` | |
| [x] | `home.php` créé (bannière, sections de la page d'accueil) | Mikajy Valiiniavo | terminé | `e776ca1` | |
| [x] | Fonction `page($vue, $donnees)` écrite ; l'accueil s'affiche avec le style complet | Mikajy Valiiniavo | terminé | `e776ca1` | |
| [x] | Chemins corrigés : CSS, JS, images en `/assets/...`, liens `.html` remplacés par des routes | Mikajy Valiiniavo | terminé | `e776ca1` | Les chemins des vues sont absolus |
| [x] | Premier point d'entrée : configuration FlightPHP, service PDO SQLite et route `/` vers `home` | Mikajy Valiiniavo | terminé | `e776ca1` | La page affiche le titre « Accueil » |
| [ ] | Répartition des tâches et lecture complète du sujet | | à faire | | |

#### Étape 1 : catégories (3 pts)

| ✔ | Tâche | Qui | Statut | Commit | Remarque |
|---|---|---|---|---|---|
| [x] | Base SQLite `data/shop.db` créée |ETU004957 |  fait |creeation de base sqlight | |
| [x] | Table `categorie` (id, nom) dans `sql/schema.sql` | ETU004957|  fait | | |
| [x] | Catégories de départ insérées : Men's, Women's, Kid's | ETU004957|  fait | | Apostrophes échappées : `'Men''s'` |
| [x] | `liste_categories()` dans `app/models/categorie.php` |ETU004957 |  fait | | |
| [ ] | `page()` transmet toujours `$categories` au header | | à faire | | |
| [ ] | `partials/header.php` : menu en `foreach`, liens vers `/categorie/@id` | | à faire | | |
| [ ] | Vérification : une 4e catégorie ajoutée en base apparaît dans le menu sans modifier le code | | à faire | | |

#### Étape 2 : produits d'une catégorie (4 pts)

| ✔ | Tâche | Qui | Statut | Commit | Remarque |
|---|---|---|---|---|---|
| [ ] | Table `produit` (id, nom, prix, description, note, photo, categorie_id) avec clé étrangère | | à faire | | note de 1 à 5 |
| [ ] | Au moins 3 produits par catégorie (images du template : `men-01.jpg`, etc.) | | à faire | | |
| [ ] | `produits_par_categorie($idCategorie)` dans `app/models/produit.php` | | à faire | | |
| [ ] | Route `/categorie/@id:[0-9]+` | | à faire | | |
| [ ] | Vue `produits.php` : photo, nom, étoiles, prix (bloc `.item` du template) | | à faire | | |
| [ ] | Nom de la catégorie affiché en titre de page | | à faire | | |
| [ ] | Requêtes préparées et `htmlspecialchars` sur les textes affichés | | à faire | | |

#### Étape 3 : fiche produit (3 pts)

| ✔ | Tâche | Qui | Statut | Commit | Remarque |
|---|---|---|---|---|---|
| [ ] | `fiche_produit($id)` retourne un produit ou `null` | | à faire | | |
| [ ] | Route `/produit/@id:[0-9]+` | | à faire | | |
| [ ] | Vue `fiche.php` : nom, prix, étoiles, description, photo | | à faire | | |
| [ ] | Produit inexistant : `Flight::notFound()` | | à faire | | |
| [ ] | Clic sur la photo ou l'icône œil (liste) mène à la fiche | | à faire | | |
| [ ] | Le « Total » varie avec la quantité (`quantity.js`) | | à faire | | |

#### Étape 4 : backoffice, ajout et liste (4 pts avec les étapes 5 et 6)

| ✔ | Tâche | Qui | Statut | Commit | Remarque |
|---|---|---|---|---|---|
| [ ] | Layout simple du backoffice sous `/admin` (tableau Bootstrap) | | à faire | | |
| [ ] | `GET /admin/produits` : tableau (id, nom, prix, catégorie) | | à faire | | |
| [ ] | `GET /admin/produits/ajout` : formulaire (nom, prix, description, note, catégorie, photo) | | à faire | | `enctype="multipart/form-data"` |
| [ ] | `POST /admin/produits/ajout` : enregistrement en base | | à faire | | |
| [ ] | Photo déplacée vers `public/uploads/` (`move_uploaded_file()`), nom unique | | à faire | | |
| [ ] | Redirection vers la liste avec `Flight::redirect()` | | à faire | | |

#### Étape 5 : backoffice, modification

| ✔ | Tâche | Qui | Statut | Commit | Remarque |
|---|---|---|---|---|---|
| [ ] | Lien ou icône « modifier » sur chaque ligne | | à faire | | |
| [ ] | `GET /admin/produits/@id/modifier` : formulaire prérempli | | à faire | | |
| [ ] | `POST /admin/produits/@id/modifier` : `UPDATE` puis redirection | | à faire | | |
| [ ] | Une seule vue de formulaire pour l'ajout et la modification | | à faire | | |

#### Étape 6 : suppression et photos multiples (2 pts pour les photos)

| ✔ | Tâche | Qui | Statut | Commit | Remarque |
|---|---|---|---|---|---|
| [ ] | Lien ou icône « supprimer » avec `confirm()` | | à faire | | |
| [ ] | Suppression par requête `POST` (jamais par un lien GET) | | à faire | | |
| [ ] | Table `photo_produit` (id, produit_id, fichier) | | à faire | | |
| [ ] | Formulaire multi-fichiers : `<input type="file" name="photos[]" multiple>` | | à faire | | |
| [ ] | La fiche produit affiche toutes les photos | | à faire | | |
| [ ] | Suppression d'un produit : lignes `photo_produit` et fichiers de `public/uploads/` supprimés | | à faire | | |

#### Étape 7 : CRUD catégorie et validations (3 pts)

| ✔ | Tâche | Qui | Statut | Commit | Remarque |
|---|---|---|---|---|---|
| [ ] | Liste des catégories (backoffice) | | à faire | | |
| [ ] | Ajout d'une catégorie | | à faire | | |
| [ ] | Modification d'une catégorie | | à faire | | |
| [ ] | Suppression d'une catégorie | | à faire | | |
| [ ] | Catégorie contenant des produits : suppression refusée, message d'erreur | | à faire | | |
| [ ] | Validation : nom obligatoire | | à faire | | |
| [ ] | Validation : prix numérique (`is_numeric`) et supérieur à 0 | | à faire | | |
| [ ] | Validation : 2 photos minimum obligatoires | | à faire | | |
| [ ] | Erreur : formulaire réaffiché avec messages et valeurs saisies, rien d'enregistré | | à faire | | |

#### Qualité du code (3 pts)

| ✔ | Tâche | Qui | Statut | Commit | Remarque |
|---|---|---|---|---|---|
| [ ] | Toutes les requêtes avec paramètres sont préparées | | à faire | | |
| [ ] | Tous les textes affichés sont échappés (`htmlspecialchars`) | | à faire | | |
| [ ] | Code organisé : routes dans `index.php`, accès base dans `app/models/`, HTML dans `app/views/` | | à faire | | |
| [ ] | Application testée de bout en bout (menu, liste, fiche, backoffice complet) | | à faire | | |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| *Exemple* 15/12/2026 | 08:30 | 09:10 | Prénom NOM | 1 | Création de `categorie`, fonction `liste_categories()`, menu en boucle | `sql/schema.sql`, `app/models/categorie.php`, `app/views/partials/header.php` | `a1b2c3d` | OK |
| 15/12/2026 | 15:22 | 16:14 | ETU004910 | 0.2.2 | Ajout du point d'entrée FlightPHP, de la connexion PDO SQLite enregistrée et de la route d'accueil | `public/index.php`, `app/views/home.php`, `data/.gitkeep` | non `66235ee` | OK |
| 15/12/2026 | 16:15 | 16:29 | ETU004910 | 0.2.3 | Séparation du layout, du header, du footer et du contenu de l'accueil ; copie des assets et ajout de `page()` | `public/index.php`, `app/views/layout.php`, `app/views/partials/header.php`, `app/views/partials/footer.php`, `app/views/home.php`, `public/assets/` | `e776ca1` | OK |
| 15/12/2026 | 16:29 | 16:40 | ETU004910 | 0.2.4 | Vérification des chemins absolus, des liens sans `.html` et de la résolution des ressources locales | `app/views/layout.php`, `app/views/partials/header.php`, `app/views/partials/footer.php`, `app/views/home.php` (vérifiés) | aucun (vérification seulement) | OK |
| | | | | | | | | |
| | | | | | | | | |
| | | | | | | | | |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :**
- **Auteur :** Prénom NOM
- **Outil et modèle :** (exemple : Claude Sonnet, ChatGPT, GitHub Copilot)
- **Étape concernée :**
- **Objectif visé :**

**Prompt envoyé :**

```text
(coller ici le prompt complet)
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> ...

**Utilisation de la réponse :** `utilisée telle quelle` / `utilisée après modification` / `rejetée`

- **Modifications faites par l'étudiant et raison :**
- **Vérification :** comment la réponse a été testée (exécution, test dans le navigateur, lecture du code)
- **Fichier(s) et commit concernés :**
- **Explication personnelle :** expliquer en 2 phrases le fonctionnement du code obtenu, avec les mots de l'étudiant

### Prompt n° 2

- **Date et heure :**
- **Auteur :**
- **Outil et modèle :**
- **Étape concernée :**
- **Objectif visé :**

**Prompt envoyé :**

```text
```

**Réponse de l'IA (résumé) :**

> ...

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :**
- **Vérification :**
- **Fichier(s) et commit concernés :**
- **Explication personnelle :**

*(ajouter autant de blocs que nécessaire)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | | | | |
| 2 | | | | |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| | | | | | | |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| | | | |
| | | | |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | | |
| 1 | | |
| 2 | | |
| 3 | | |
| 4 | | |
| 5 | | |
| 6 | | |
| 7 | | |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées
