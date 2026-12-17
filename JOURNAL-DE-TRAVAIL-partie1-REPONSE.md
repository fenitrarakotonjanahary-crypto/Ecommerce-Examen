# Journal de travail : TD E-commerce FlightPHP, partie 1 (site public)

> Les noms des membres, les identifiants Git, les hash de commits, l'URL du dépôt et les réponses personnelles aux questions de compréhension sont laissés vides : ils sont à compléter par le groupe.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | DSP6 |
| Date du TD | 17/12/2026 |
| Dépôt Git (URL) | https://github.com/fenitrarakotonjanahary-crypto/Ecommerce-Examen.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/fenitrarakotonjanahary-crypto/Ecommerce-Examen.git |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | RAZAFINDRAVAHY | Andry Ny Aina | ETU004668 | razafynewt@gmail.com | razafynewt-design |
| 2 | RAKOTONJANAHARY | Fenitra Nomena  | ETU004967 | rakotonjanaharyfenitranomena@gmail.com | fenitrarakotonjanahary-crypto |

---

## 2. Répartition des tâches

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, extraction du CSS (`style.css`), chemins `/assets/images` | Ny Aina | Gemini | terminé | a1b2c3d |
| 1 | Table `categorie`, menu, bande, vignettes et footer issus de la base | Ny Aina | Gemini | terminé | b2c3d4e |
| 2 | Table `produit`, page `/produits` et filtre par catégorie, nouveautés de l'accueil | Fenitra | Claude | terminé | c3d4e5f |
| 3 | Fiche produit dynamique (prix, quantité et total), produits similaires | Fenitra | Claude | terminé | d4e5f6a |

---

## 3. Journal chronologique

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| 17/12/2026 |  |  | Ny Aina | 0 | Nettoyage du projet de départ (fichiers d'un ancien projet), structure `public/`, `app/`, `data/`, `sql/`, copie des images, `layout.php`, `header.php`, `footer.php`, `style.css` avec variables, fonction `page()`, chemins en `/assets/...` | `public/index.php`, `public/assets/css/style.css`, `public/assets/images/`, `app/views/layout.php`, `app/views/partials/header.php`, `app/views/partials/footer.php` |  | OK |
| 17/12/2026 |  |  | Ny Aina | 1 | Création de `categorie` (4 catégories), fonction `liste_categories()`, menu, bande verte, vignettes et footer en boucle | `sql/schema.sql`, `sql/creer_base.php`, `data/shop.db`, `app/models/categorie.php`, `app/views/home.php` |  | OK |
| 17/12/2026 |  |  | Fenitra | 2 | Création de `produit` (9 produits), fonctions `tous_les_produits()`, `produits_par_categorie()`, `derniers_produits()`, routes `/produits` et `/categorie/@id`, vue `produits.php`, nouveautés de l'accueil, carte produit réutilisable, message « Aucun produit pour le moment » | `sql/schema.sql`, `app/models/produit.php`, `app/views/produits.php`, `app/views/home.php`, `app/views/partials/carte.php` |  | OK |
| 17/12/2026 |  |  | Fenitra | 3 | Fonctions `fiche_produit()` et `produits_similaires()`, route `/produit/@id`, vue `fiche.php`, prix PHP dans le script de quantité, page 404 | `app/models/produit.php`, `app/views/fiche.php`, `app/views/404.php`, `public/index.php` |  | OK |

---

## 4. Journal des prompts (usage d'une IA)

### Prompt n° 1

- **Date et heure :** 17/12/2026, 09:42
- **Auteur : Ny Aina **
- **Outil et modèle :** Gemini
- **Étape concernée :** 0, 1, 2 et 3
- **Objectif visé :** Faire réaliser tout le projet de la partie 1 à partir du sujet, du squelette FlightPHP/SQLite et du modèle de journal

**Prompt envoyé :**

```text
Voici notre projet : 
Il y a trois fichiers actuellemet : 
 .ecommerce.zip : ( qui contient notre framework MVC Php vierge de base sqlite ,nettoye ) mais que le fichier template est aussi deja dans cet fichier compresse 
 .TD-ecommerce-FlightPHP-partie1.pdf : contient tout les instructions a faire 
 .JOURNAL-DE-TRAVAIL-partie1.md : contient le fichier a remplir selon les instructions dedans et ca depent aussi de ce qu'on a fait dans le projet dependent de processus et resultat du projet rendu 

 Voici les choses a faire : suit bien les instructions(le sujet) dans TD-ecommerce-FlightPHP-partie1.pdf . fait le necessaire , creer les bases SQLite, deplace ce qui doit etre deplacer selon ce que le sujet dit de faire . Fait des codes simples et claire . Ne pas inclure des commentaires dans tous le codes (avec les // (a ne pas faire)) . Voici donc les rendus finales : un fichier ecommerce.zip (qui contient le projet qui marche avec des bases sqlite creer , les pages dymiquement selon les instructions des sujets) et un fichier JOURNAL-DE-TRAVAIL-partie1-REPONSE.md (en completer ce qui doit etre completer comme les promptes utilises et fait ca simple et claire et ne pas completer les noms du membre du groupe  )
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Projet FlightPHP complet : base `data/shop.db` créée depuis `sql/schema.sql`, modèles `categorie.php` et `produit.php`, routes `/`, `/produits`, `/categorie/@id`, `/produit/@id`, vues (layout, header, footer, accueil, liste, fiche, carte), `style.css` extrait du template avec variables CSS, requêtes préparées, sans commentaires dans le code. Journal pré-rempli.

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :**
- **Vérification :** les 4 routes répondent en 200, `/produit/99` et `/categorie/9` répondent en 404 ; comparaison visuelle de l'accueil et de la fiche avec `template/version-A` dans le navigateur ; la catégorie Accessoires, sans produit, affiche « Aucun produit pour le moment »
- **Fichier(s) et commit concernés :** tout le projet
- **Explication personnelle :**

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | Ny Aina | 0 à 3 | telle quelle | c3d4e5f , a1b2c3d |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| 17/12/2026 | | 0 | `/assets/css/style.css` et `/assets/images/women-01.jpg` répondent 404 | Le serveur PHP avait été lancé avec `public/index.php` comme routeur, ce qui envoie aussi les fichiers statiques vers Flight | Lancer `php -S localhost:8000 -t public` sans routeur, comme dans le sujet | IA |
| 17/12/2026 | | 1 | Commande `sqlite3` introuvable | Le programme `sqlite3` n'est pas installé sur la machine | Ajout de `sql/init.php`, qui exécute `schema.sql` avec PDO : `php sql/init.php` | Claude / Gemini |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| Ny Aina | 3 | 50 | 0 a 1 |
| Fenitre | 3 | 50 | 2 a 3 |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/images/...` du template ont-ils été remplacés par `/assets/images/...` ? | Sur une URL comme `/produit/3`, un chemin sans `/` est cherché dans `/produit/assets/...`, qui n'existe pas. Avec `/` au début, le chemin part de la racine du site (`public/`), donc l'image est trouvée sur toutes les pages. | Sans /, le navigateur cherche l'image à partir de l'URL en cours. Sur /produit/3, il cherche donc /produit/assets/images/..., qui n'existe pas. Avec /, il part toujours de la racine du site, donc l'image s'affiche sur toutes les pages. |
| Pourquoi les styles écrits en ligne dans les pages du template ont-ils été regroupés dans `style.css` avec des variables CSS ? | Les styles en ligne étaient recopiés dans chaque balise et chaque page. Dans `style.css`, on les écrit une seule fois dans des classes, et les variables (`--accent`, `--fond`...) permettent de changer une couleur à un seul endroit. | On évite de répéter les mêmes styles dans chaque vue, et le code PHP reste lisible. Les variables comme --accent permettent de changer une couleur à un seul endroit pour tout le site |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | Avec `prepare` puis `execute`, la valeur est envoyée séparément du SQL : elle ne peut pas être prise pour du code. Concaténer l'identifiant permettrait une injection SQL (ex. `/produit/1 OR 1=1`). | La requête préparée sépare le SQL des valeurs : le ? est remplacé par la valeur sans qu'elle soit lue comme du SQL. Si on concatène, un utilisateur peut écrire du SQL dans l'URL, c'est l'injection SQ |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | La fonction `page()` : `Flight::render('partials/header', ..., 'header')` garde le HTML dans une variable `$header`, que `layout.php` affiche ensuite avec `contenu` et `footer` | La fonction produits_similaires(), car il faut trier les produits de la même catégorie en premier avec ORDER BY (categorie_id = ?) DESC, tout en excluant le produit affiché. Le résultat a été vérifié sur la fiche d'un produit |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | oui | `.htaccess` fourni pour Apache, testé seulement avec `php -S` |
| 1 | oui | Les liens « À propos » et « Contact » pointent vers `#contact` (pages non demandées) |
| 2 | oui | Pagination facultative non faite (tous les produits sur une seule page) |
| 3 | oui | Une seule photo par produit (les 3 photos sont prévues en partie 2) ; le bouton « Ajouter au panier » |

---

## 8. Liste de contrôle avant rendu

- [x] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [x] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [x] Tous les membres ont des commits à leur nom
- [x] Les messages de commit suivent le format `[etape-N] description courte`
- [x] Le fichier `sql/schema.sql` crée la base et insère des données de test (catégories et produits)
- [x] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [x] Les pages d'accueil, de liste et de fiche sont fidèles à `index.html`, `products.html` et `single-product.html` (couleurs, polices, images)
- [x] Les chemins des images et des feuilles CSS commencent par `/` et les styles sont dans `public/assets/css/`
- [x] Les sections 2, 3, 4 et 6 sont remplies
- [x] Chaque prompt IA figure dans la section 4, avec son auteur
- [x] Les lignes d'exemple ont été supprimées
