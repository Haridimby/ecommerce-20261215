# TODO — TD E-commerce FlightPHP (Hexashop)

**Boutique en ligne dynamique** — FlightPHP, SQLite, template Hexashop, backoffice de gestion du catalogue

## Consignes de remplissage

- Ce fichier est à placer à la racine du dépôt Git, sous le nom `TODO.md`.
- Cocher chaque case terminée : `[ ]` devient `[x]`.
- Renseigner la colonne **Statut** : `À faire`, `En cours`, `Fait` ou `Bloqué`.
- Renseigner la colonne **Qui** avec le prénom de la personne responsable.
- Faire un commit à chaque étape cochée, puis pousser sur le dépôt (`git push`) afin de rendre l'avancement visible.
- Indiquer en dernière colonne le point bloquant éventuel ou une remarque courte.

## Identification

| Champ | Valeur |
|---|---|
| Étudiant 1 : nom, prénom | |
| Étudiant 1 : numéro étudiant | |
| Étudiant 1 : user Git | |
| Étudiant 2 : nom, prénom (si binôme) | |
| Étudiant 2 : numéro étudiant | |
| Étudiant 2 : user Git | |
| SGBD | SQLite (`data/shop.db`) |
| Lien du dépôt Git | |
| Date de dernière mise à jour | |

## Avancement global

| Partie | Barème | Progression (cases cochées / total) |
|---|---|---|
| 0. Mise en place technique (layout, header, footer, chemins) | 3 pts | / 9 |
| 1. Catégories : menu issu de la base | 3 pts | / 7 |
| 2. Produits d'une catégorie | 4 pts | / 7 |
| 3. Fiche produit | 3 pts | / 6 |
| 4. Backoffice : ajout et liste | 4 pts (avec 5 et 6) | / 6 |
| 5. Backoffice : modification | (voir 4) | / 4 |
| 6. Backoffice : suppression et photos multiples | 2 pts photos | / 6 |
| 7. CRUD catégorie et validations | 3 pts | / 9 |
| 8. Qualité du code et finalisation | 3 pts | / 7 |

Total : 25 points.

---

## 0. Mise en place technique (Étape 0)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Dépôt Git créé et partagé avec l'enseignant | | À faire | |
| [ ] | FlightPHP installé (`composer require flightphp/core`) et serveur lancé (`php -S localhost:8000 -t public`) | | À faire | |
| [ ] | Structure en place : `public/`, `app/views`, `app/models`, `data/`, `sql/` | | À faire | |
| [ ] | Dossier `assets/` du template copié dans `public/assets/` | | À faire | |
| [ ] | `layout.php`, `partials/header.php` et `partials/footer.php` créés à partir de `index.html` | | À faire | |
| [ ] | `home.php` créé (bannière, sections de la page d'accueil) | | À faire | |
| [ ] | Fonction `page($vue, $donnees)` écrite ; l'accueil s'affiche avec le style complet | | À faire | |
| [ ] | Chemins corrigés : CSS, JS et images commencent par `/` (ex : `/assets/css/...`), liens `.html` remplacés par des routes | | À faire | Piège : sur `/produit/3`, un chemin relatif casse le style |
| [ ] | Répartition des tâches et lecture complète du sujet | | À faire | |

## 1. Catégories (Étape 1)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Base SQLite `data/shop.db` créée | | À faire | |
| [ ] | Table `categorie` (id, nom) dans `sql/schema.sql` | | À faire | |
| [ ] | Catégories de départ insérées : Men's, Women's, Kid's | | À faire | Apostrophes échappées (`'Men''s'`) |
| [ ] | `liste_categories()` dans `app/models/categorie.php` | | À faire | |
| [ ] | `page()` transmet toujours `$categories` au header | | À faire | |
| [ ] | `partials/header.php` : menu généré par `foreach`, liens vers `/categorie/@id` | | À faire | |
| [ ] | Vérification : une 4e catégorie ajoutée directement en base apparaît dans le menu sans toucher au code | | À faire | |

## 2. Produits d'une catégorie (Étape 2)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Table `produit` (id, nom, prix, description, note, photo, categorie_id) avec clé étrangère | | À faire | note de 1 à 5 |
| [ ] | Au moins 3 produits par catégorie insérés (images du template : `men-01.jpg`, etc.) | | À faire | |
| [ ] | `produits_par_categorie($idCategorie)` dans `app/models/produit.php` | | À faire | |
| [ ] | Route `/categorie/@id:[0-9]+` | | À faire | |
| [ ] | Vue `produits.php` : photo, nom, étoiles, prix (bloc `.item` du template) | | À faire | |
| [ ] | Nom de la catégorie affiché en titre de page | | À faire | |
| [ ] | Requêtes préparées (`prepare`, `execute`) et `htmlspecialchars` sur les textes affichés | | À faire | |

## 3. Fiche produit (Étape 3)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | `fiche_produit($id)` retourne un produit ou `null` | | À faire | |
| [ ] | Route `/produit/@id:[0-9]+` | | À faire | |
| [ ] | Vue `fiche.php` : nom, prix, étoiles, description, photo | | À faire | |
| [ ] | Produit inexistant : `Flight::notFound()` | | À faire | |
| [ ] | Le clic sur la photo ou l'icône œil, dans la liste, mène à la fiche | | À faire | |
| [ ] | Le montant « Total » varie avec la quantité (boutons + et -, `quantity.js`) | | À faire | |

## 4. Backoffice : ajout et liste (Étape 4)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Layout simple du backoffice sous `/admin` (tableau Bootstrap) | | À faire | |
| [ ] | `GET /admin/produits` : tableau (id, nom, prix, catégorie) | | À faire | |
| [ ] | `GET /admin/produits/ajout` : formulaire (nom, prix, description, note, catégorie, photo) | | À faire | `enctype="multipart/form-data"` |
| [ ] | `POST /admin/produits/ajout` : enregistrement en base | | À faire | |
| [ ] | Photo déplacée vers `public/uploads/` avec `move_uploaded_file()`, sous un nom unique | | À faire | |
| [ ] | Redirection vers la liste avec `Flight::redirect()` | | À faire | |

## 5. Backoffice : modification (Étape 5)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Lien ou icône « modifier » sur chaque ligne de la liste | | À faire | |
| [ ] | `GET /admin/produits/@id/modifier` : formulaire prérempli | | À faire | |
| [ ] | `POST /admin/produits/@id/modifier` : `UPDATE` puis redirection | | À faire | |
| [ ] | Une seule vue de formulaire pour l'ajout et la modification | | À faire | |

## 6. Backoffice : suppression et photos multiples (Étape 6)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Lien ou icône « supprimer » avec fenêtre de confirmation (`confirm()`) | | À faire | |
| [ ] | Suppression par requête `POST` (jamais par un lien GET) | | À faire | |
| [ ] | Table `photo_produit` (id, produit_id, fichier) | | À faire | |
| [ ] | Formulaire multi-fichiers : `<input type="file" name="photos[]" multiple>` | | À faire | |
| [ ] | La fiche produit affiche toutes les photos | | À faire | |
| [ ] | Suppression d'un produit : lignes `photo_produit` et fichiers de `public/uploads/` supprimés aussi | | À faire | |

## 7. CRUD catégorie et validations (Étape 7)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Liste des catégories (backoffice) | | À faire | |
| [ ] | Ajout d'une catégorie | | À faire | |
| [ ] | Modification d'une catégorie | | À faire | |
| [ ] | Suppression d'une catégorie | | À faire | |
| [ ] | Catégorie contenant des produits : suppression refusée avec un message d'erreur | | À faire | |
| [ ] | Validation : nom obligatoire | | À faire | |
| [ ] | Validation : prix numérique (`is_numeric`) et supérieur à 0 | | À faire | |
| [ ] | Validation : 2 photos minimum obligatoires | | À faire | |
| [ ] | En cas d'erreur : formulaire réaffiché avec messages et valeurs saisies, aucune donnée enregistrée | | À faire | |

## 8. Qualité du code et finalisation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Toutes les requêtes avec paramètres sont préparées | | À faire | |
| [ ] | Tous les textes affichés sont échappés (`htmlspecialchars`) | | À faire | |
| [ ] | Code organisé : routes dans `index.php`, accès base dans `app/models/`, HTML dans `app/views/` | | À faire | |
| [ ] | Application testée de bout en bout (menu, liste, fiche, backoffice complet) | | À faire | |
| [ ] | Dépôt propre : projet FlightPHP, `data/shop.db`, `sql/schema.sql`, `README.md` | | À faire | |
| [ ] | `README.md` : installation, lancement, répartition du travail | | À faire | |
| [ ] | Dernier commit poussé avant l'heure limite | | À faire | |

---

## Journal de bord

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| | | | |
| | | | |
| | | | |
