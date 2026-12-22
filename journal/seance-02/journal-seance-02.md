# Journal de la séance 2 : PHP à l'ancienne et SQLite

| Champ | Valeur |
|---|---|
| **Numéro ETU** | ETU002420 |
| **Nom et prénom** | FANOMEZANTSOA Manoaniaina Valisoa |
| **Date** |22-12-2026 |
| **Durée réelle** | Environ 3 h |
| **Dépôt public** | https://github.com/valsoa/m1-pret-materiel |
| **Chemin de ce journal** | journal/seance-02/journal-seance-02.md |
| **Dernier commit** | `330c87c` |
| **Système et version de PHP** | Linux, Ubuntu 24.04.4 LTS, PHP 8.4.28 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☑ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☑ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☑ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☑ | ☐ | ☐ |
| Échappement et failles XSS | ☑ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 13:06 | 1 | Complété les trous de `inc/db.php` (`sqlite`, `ERRMODE_EXCEPTION`, `FETCH_ASSOC`) et de `init.php` (`exec`, `fetchColumn`), et rempli `schema.sql`. Lancé `php init.php` deux fois : 4 équipements à chaque fois. Vérifié que `data/pret.sqlite` existe et qu'il est ignoré par Git. Fait des recherches pour répondre aux questions de la partie 1. | Je ne comprenais pas pourquoi le second lancement de `php init.php` affichait toujours 4 équipements. | Recherche avec l'aide de l'IA et relecture de `schema.sql` : les tables sont supprimées avec `DROP TABLE IF EXISTS`, puis recréées et remplies à nouveau. |
| 13:50 | 2 | Remplacé le tableau statique de `liste.php` par un tableau alimenté par la base (`query`, `fetchAll`, `foreach`, `e()`). Les 4 équipements de la base s'affichent, triés par référence. | Comprendre pourquoi on met `(int)` devant `$eq['id']`. | `(int)` convertit la valeur de `id` en entier : le lien vers `detail.php` contient donc toujours un nombre. |
| 14:10 | 3 | J'ai commencé par étudier le cahier des charges de `formulaire.php`. J'ai écrit le traitement PHP à partir de ce cahier des charges, avec l'aide de l'IA pour la syntaxe. J'ai ensuite relu le code et effectué les 6 tests dans le navigateur. Tous les résultats étaient conformes. | Comprendre pourquoi il faut vérifier les données côté serveur alors que le formulaire a déjà `required`. | Question posée à l'IA (échange n° 3) et comparaison avec mes tests : `required` est vérifié par le navigateur et peut être contourné. Le serveur, lui, refuse l'équipement modifié dans les outils de développement. |
| 15:30 | 4 | Page `detail.php` écrite avec l'aide de l'IA (échange n° 4), à partir de ma page HTML de la séance 1. Elle lit l'`id` dans l'URL, affiche la référence, la désignation et l'état, puis l'historique des prêts du plus récent au plus ancien. Le bouton « Emprunter » s'affiche seulement si l'équipement est disponible et ouvre `formulaire.php?equipement=...`. La redirection de `formulaire.php` mène maintenant à la page de l'équipement, et non plus à `liste.php`. | Un `id` peut être absent, être du texte (`abc`) ou ne correspondre à aucun équipement (`999`). Dans tous ces cas, il faut un message d'erreur et le code 404. | `filter_input` avec `FILTER_VALIDATE_INT` vérifie que l'`id` est un entier positif. Si l'`id` est invalide ou si `fetch()` renvoie `false`, `http_response_code(404)` est appelé avant le HTML, car le code HTTP part avant le contenu de la page. |
| 15:45 | 5 | 45 lignes identiques comptées entre les trois pages. Avec l'IA (échange n° 5), création de `inc/header.php` (`<head>` et menu) et de `inc/footer.php` (pied de page et script Bootstrap). `liste.php`, `formulaire.php` et `detail.php` les appellent avec `require`. | Le titre et le lien actif du menu changent selon la page, alors que l'en-tête est maintenant le même fichier pour toutes. | Chaque page définit `$titre` et `$pageActive` avant le `require`. L'en-tête s'en sert pour le `<title>`, la classe `active` et `aria-current`. |
| 18:26 | 6 | Recherche par désignation ajoutée dans `liste.php` avec une requête préparée. Comparaison avec une version concaténée (expérience A) et affichage du nom de l'emprunteur sans puis avec `e()` dans `detail.php` (expérience B). | Comprendre pourquoi `' OR '1'='1` affiche tous les équipements, et pourquoi la requête préparée n'empêche pas la faille XSS. | Avec la concaténation, l'apostrophe ferme la chaîne et la suite est lue comme du SQL. Avec la requête préparée, la saisie reste un simple texte. Pour la faille XSS, le problème vient de l'affichage : il faut utiliser `e()`. |
| 18:57 | 7 | Défi A (retour de prêt) : bouton « Enregistrer le retour » pour les prêts en cours dans l'historique de `detail.php` et dans la nouvelle page `historique.php`, et traitement dans `retour.php` (POST, transaction). Détails dans la section 7. | Le retour modifie deux tables (`prets` et `equipements`), et il ne faut pas pouvoir enregistrer deux fois le même retour. | Une transaction regroupe les deux `UPDATE` : ils sont validés ou annulés ensemble. La condition `date_retour_effective IS NULL` et `rowCount()` permettent de refuser un retour déjà enregistré. |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Le second lancement affiche le même message : `Base créée : 4 équipements`. `init.php` réexécute tout le fichier `schema.sql` : il supprime les tables avec `DROP TABLE IF EXISTS`, crée à nouveau les tables avec `CREATE TABLE` et ajoute les données avec `INSERT INTO`.
>
> `PDO::ERRMODE_EXCEPTION` permet de lancer une exception lorsqu'une erreur SQL se produit, afin de mieux détecter et gérer les erreurs.
>
> Le fichier `.sqlite` n'est pas versionné parce qu'il contient des données locales qui peuvent changer.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Les deux permettent d'afficher une valeur à l'écran. La différence est que :
>
> - `<?php ; ?>` est la syntaxe complète pour afficher une valeur ;
> - `<?=  ?>` est un raccourci pour `<?php echo ; ?>`.
>
> `(int)` permet de convertir une valeur en nombre entier (integer). Devant `$eq['id']`, il signifie que PHP convertit la valeur de `id` en entier.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Non, le résultat ne serait pas le même.
>
> - **Avec redirection** : après l'envoi, le navigateur va sur `liste.php` avec une requête GET. F5 recharge seulement la liste, aucun nouveau prêt n'est enregistré.
> - **Sans redirection** : le navigateur reste sur la réponse du POST. F5 propose de renvoyer le formulaire, donc de refaire l'enregistrement. Dans mon application, le second envoi serait quand même refusé, car l'équipement est déjà passé à « Prêté ».

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 45 lignes différentes (comptées par l'IA avec une commande) étaient présentes à la fois dans `liste.php`, `formulaire.php` et `detail.php` (sans les lignes vides et sans tenir compte de l'indentation). Ce sont surtout le `<head>`, le menu, le pied de page et les liens vers Bootstrap.
>
> Si le fichier est introuvable, `include` affiche un avertissement et la page continue. `require` provoque une erreur fatale et arrête le script. Pour `inc/db.php`, `require` est donc mieux adapté : sans la connexion, la page ne peut pas fonctionner.
>
> Un fichier inclus utilise les variables de la page qui l'appelle, par exemple un `$titre` pour l'en-tête. Rien ne l'indique clairement : si j'oublie de définir la variable ou si je me trompe de nom, j'obtiens un avertissement et un titre vide. Un fichier inclus peut aussi écraser une variable de la page qui porte le même nom.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, une requête préparée ne suffit pas. Elle protège la base contre l'injection SQL, car la valeur est envoyée séparément de la requête. Mais elle n'empêche pas d'enregistrer un nom comme `<script>alert(1)</script>`. Si la page affiche ce nom sans échappement, le navigateur exécute le script.
>
> Les deux ne sont pas interchangeables : la requête préparée sert quand on envoie une valeur à la base, et `e()` (donc `htmlspecialchars`) sert quand on affiche une valeur dans la page HTML. Il faut aussi garder la validation côté serveur, par exemple pour les dates et l'état de l'équipement.
>
> **Quand la requête préparée suffit** : quand on envoie une valeur à la base (`WHERE`, `INSERT`, `UPDATE`) et que le seul risque est l'injection SQL. Exemple : la recherche `q` dans `liste.php`. Elle ne protège que les valeurs : un nom de table ou de colonne ne peut pas être remplacé par un `?`.
>
> **Quand l'échappement HTML reste nécessaire** : chaque fois qu'on affiche dans une page une donnée qui peut venir d'un utilisateur, même si elle sort de la base. Exemple : le nom de l'emprunteur dans `detail.php`. L'`INSERT` préparé enregistre `<script>alert('XSS')</script>` sans problème, et c'est l'affichage sans `e()` qui le rend dangereux.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | L'envoi du formulaire affiche 5 messages d'erreur : nom obligatoire, e-mail non valide, date de sortie obligatoire, date de retour prévue obligatoire et « Choisissez un équipement disponible. ». Aucun prêt n'est enregistré. | Oui |
| E-mail invalide | En saisissant « pasunemail », le message « L'adresse e-mail n'est pas valide. » s'affiche. Le formulaire est envoyé, mais le serveur le refuse : aucun prêt n'est ajouté. | Oui |
| Retour antérieur à la sortie | En mettant une date de retour antérieure à la date de sortie, le message « Le retour prévu ne peut pas être antérieur à la sortie. » s'affiche. Aucun prêt n'est enregistré. | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | En remplissant correctement le formulaire avec l'équipement VP-001, le prêt est enregistré. Je suis redirigée vers `liste.php` et l'état du vidéoprojecteur passe de « Disponible » à « Prêté ». Le nombre de prêts passe de 3 à 4. | Oui |
| Actualisation (F5) après enregistrement | Après avoir actualisé la page `liste.php`, aucun message ne s'affiche et aucun nouveau prêt n'est créé. Le nombre de prêts reste à 4. | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | En remplaçant l'identifiant de l'équipement RP-003 par celui de PC-014 (`equipement=2`) dans les outils de développement, le serveur refuse l'enregistrement et affiche « Choisissez un équipement disponible. ». Aucun nouveau prêt n'est ajouté. | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$pdo->query("SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference")`
- **Recherche normale** (valeur saisie et résultat) : `Vid` : un seul équipement, VP-001 (Vidéoprojecteur).
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : la requête devient `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`. Les 4 équipements sont renvoyés. L'apostrophe saisie ferme la chaîne, et la suite est lue comme du SQL. Ici, c'est `LIKE '%'` qui accepte toutes les lignes, car `'1'='1%'` est faux.
- **Correction appliquée** (copiez la ligne de code) : `$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');` puis `$requete->execute(['%' . $q . '%']);`
- **Résultat après correction** : La recherche `' OR '1'='1` affiche « Aucun équipement », car elle est traitée comme un simple texte. La recherche `Vid` renvoie toujours VP-001.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>` (`detail.php`, ligne 91)
- **Valeur enregistrée** : `<script>alert('XSS')</script>` comme nom d'emprunteur
- **Comportement observé dans la page** : Sans `e()`, une alerte « XSS » s'ouvre au chargement de `detail.php?id=3`. Le nom n'apparaît pas dans l'historique, car le navigateur a exécuté la balise `<script>` au lieu de l'afficher.
- **Explication** : la requête préparée enregistre le nom sans le modifier. Sans échappement, le navigateur lit ce nom comme du code HTML et exécute le script au lieu d'afficher le texte.
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>`. Le HTML contient maintenant `&lt;script&gt;` : le nom s'affiche comme du texte et aucune alerte n'apparaît. La base a ensuite été réinitialisée avec `php init.php`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1
- **Essai seul avant le prompt** (durée, résultat) : durée non notée. J'ai lancé `php init.php` deux fois et vu le même message, sans savoir l'expliquer.
- **Prompt envoyé** (question reformulée avec l'aide de l'IA) : « J'ai lancé `php init.php` deux fois et j'obtiens à chaque fois "Base créée : 4 équipements". Pourquoi est-ce que je n'ai pas 8 équipements, alors que les `INSERT` de `schema.sql` sont exécutés deux fois ? Je pense que c'est lié aux lignes `DROP TABLE IF EXISTS`. Explique-moi ce qui se passe étape par étape, sans modifier mon code. »
- **Réponse retenue** (résumé) : `init.php` réexécute tout `schema.sql`. Au second lancement, `DROP TABLE IF EXISTS` supprime les tables et leurs données, `CREATE TABLE` les recrée vides, puis `INSERT INTO` ajoute de nouveau les 4 équipements. La base est donc remise à zéro à chaque lancement.
- **Réponse rejetée ou modifiée**, avec la raison : aucune partie rejetée. J'ai reformulé l'explication avec mes mots pour répondre à la question de la partie 1 .
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : comparaison avec le résultat dans le terminal : `Base créée : 4 équipements` aux deux lancements, ce qui correspond à l'explication.
- **Apprentissage** (une phrase, avec vos mots) : relancer `php init.php` réexécute tout `schema.sql` : les tables sont supprimées, recréées, puis les données sont ajoutées à nouveau.

### Échange n° 2

- **Partie / niveau** : Partie 3 (formulaire), exercice de débogage.
- **Essai seul avant le prompt** : J'ai parcouru le fichier `formulaire.php` pour comprendre l'organisation du formulaire et les traitements effectués lors de l'enregistrement d'un prêt.
- **Prompt envoyé (résumé)** : J'ai demandé à Claude Code de créer volontairement des erreurs dans le fichier `formulaire.php` pour me permettre de m'exercer au débogage. Je lui ai ensuite demandé de m'aider à identifier les problèmes, à comprendre leur origine et à appliquer les corrections.
- **Réponse retenue** : Cinq erreurs ont été introduites et corrigées : un attribut `name` incorrect, une condition de date inversée, un oubli de validation de transaction avec `commit()`, un mauvais ordre des paramètres SQL et une fonction d'échappement `e()` manquante.
- **Réponse rejetée ou modifiée, avec la raison** : J'ai conservé les corrections proposées, car elles répondaient aux problèmes identifiés et respectaient le fonctionnement attendu du formulaire.
- **Vérification effectuée** : Le formulaire a été testé avec plusieurs situations : dates incorrectes, prêt valide et saisie de caractères HTML. Les résultats ont confirmé le bon enregistrement des prêts, la mise à jour de l'état du matériel et la protection des données affichées.
- **Apprentissage** (une phrase, avec vos mots) : J'ai appris à repérer plusieurs types d'erreurs dans un formulaire PHP et à comprendre le rôle des requêtes SQL, des transactions et de la validation des données.

### Échange n° 3

- **Partie / niveau** : Partie 3 (validation du formulaire)
- **Essai seul avant le prompt** (durée, résultat) : durée non notée. J'avais déjà testé le formulaire (section 3) : en modifiant la valeur de l'équipement dans les outils de développement, j'ai vu que le serveur refusait l'enregistrement. Je savais aussi depuis la séance 1 que `required` est vérifié par le navigateur, mais je n'avais pas encore rédigé d'explication complète.
- **Prompt envoyé** : « Pourquoi faut-il vérifier les données côté serveur même si le formulaire possède des attributs HTML comme `required` ? »
- **Réponse retenue** (résumé) : `required` et `type="email"` sont vérifiés par le navigateur, donc côté utilisateur. On peut les contourner : supprimer l'attribut dans les outils de développement, ou envoyer une requête POST sans passer par le formulaire (avec `curl` par exemple). Ils servent à aider l'utilisateur, pas à protéger l'application. Seul le serveur peut garantir que les données sont correctes avant l'enregistrement. Il vérifie aussi ce que `required` ne peut pas vérifier : une date de retour qui n'est pas antérieure à la sortie, un équipement encore disponible dans la base.
- **Réponse rejetée ou modifiée**, avec la raison : aucune. J'ai gardé la réponse proposée.
- **Vérification effectuée** : comparaison avec les tests de la section 3. En modifiant la valeur du champ `equipement` dans les outils de développement, le serveur refuse l'enregistrement et affiche « Choisissez un équipement disponible. ». Dans `formulaire.php`, chaque champ obligatoire est bien contrôlé en PHP avant l'`INSERT`.
- **Apprentissage** (une phrase, avec vos mots) : `required` aide l'utilisateur à bien remplir le formulaire, mais on peut le contourner ; c'est la vérification en PHP qui protège les données.

### Échange n° 4

- **Partie / niveau** : Partie 4 (page détail), questions des parties 5 et 6, bilan.
- **Essai seul avant le prompt** : J'ai étudié la structure existante de `detail.php`, qui contenait encore le HTML statique réalisé lors de la séance 1.
- **Prompt envoyé (résumé)** : J'ai fourni à Claude Code le cahier des charges de `detail.php` afin de lui demander de réaliser la page détail et de compléter les différentes parties de mon journal.
- **Réponse retenue** : L'IA a développé le code PHP de `detail.php`, modifié la redirection de `formulaire.php` et proposé les réponses aux questions des parties 4, 5 et 6 ainsi que les trois défauts du bilan.
- **Réponse rejetée ou modifiée, avec la raison** : J'ai refusé les modifications supplémentaires concernant `inc/header.php`, `inc/footer.php` et la recherche dans `liste.php`, car elles ne faisaient pas partie de ma demande. L'IA a annulé ces modifications.
- **Vérification effectuée** : J'ai vérifié le fonctionnement de la page détail, la validité des identifiants, l'affichage du bouton « Emprunter » selon l'état du matériel, la redirection après un prêt et la sécurité de l'affichage des données saisies.
- **Apprentissage** (une phrase, avec vos mots) : J'ai compris comment utiliser PHP pour récupérer un identifiant depuis une URL, rechercher les informations correspondantes dans une base de données et les afficher dynamiquement, tout en vérifiant les données reçues et en sécurisant leur affichage.

### Échange n° 5

- **Partie / niveau** : Partie 5 (factorisation), niveau 2
- **Essai seul avant le prompt** : J'ai comparé les trois pages PHP pour repérer les parties de code répétées, notamment le menu, l'en-tête et le pied de page. J'ai identifié les éléments communs et réfléchi à la manière de les regrouper dans des fichiers séparés.
- **Prompt envoyé (résumé)** : J'ai fourni à Claude Code l'énoncé de la partie 5 pour lui demander de factoriser les éléments communs aux différentes pages.
- **Réponse retenue** : L'IA a identifié les lignes communes, créé `inc/header.php` et `inc/footer.php`, remplacé le code répété dans les trois pages et rédigé les textes de la partie 5 dans ce journal.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune modification n'a été rejetée. J'ai conservé la solution proposée.
- **Vérification effectuée** : J'ai vérifié que le HTML généré avant et après la factorisation restait identique, à l'exception des espaces et des commentaires. J'ai également vérifié qu'un identifiant inexistant renvoyait toujours une erreur 404 et qu'un prêt valide redirigeait correctement vers la page de l'équipement.
- **Apprentissage** (une phrase, avec vos mots) : J'ai compris que `require` permet de réutiliser un même morceau de code dans plusieurs pages PHP et d'éviter les répétitions, à condition de préparer les variables nécessaires avant son inclusion.

### Échange n° 6

- **Partie / niveau** : Partie 6 (sécurité)
- **Essai seul avant le prompt** : J'avais déjà la recherche avec requête préparée dans `liste.php` et la fonction `e()` dans `detail.php`. J'avais aussi dans ce journal la version concaténée et la ligne sans échappement à tester.
- **Prompt envoyé (résumé)** : J'ai demandé de l'aide pour réaliser les expériences A (injection SQL) et B (faille XSS), en comprenant les différences entre les versions vulnérables et corrigées.
- **Réponse retenue** : J'ai réalisé moi-même l'injection SQL, mais j'ai rencontré des difficultés pour comprendre et réaliser certains tests. Avec l'aide de l'IA, j'ai pu poursuivre les expériences, comparer les versions vulnérables et corrigées, puis vérifier la restauration du code initial et de la base de données.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune réponse rejetée. J'ai conservé les explications proposées après avoir pris connaissance des résultats des tests.
- **Vérification effectuée** : Tests exécutés par l'IA avec `curl` et un Chrome automatisé : 4 équipements affichés avec la concaténation et aucun avec la requête préparée ; une alerte sans `e()` et aucune avec `e()`.
- **Apprentissage** (une phrase, avec vos mots) : J'ai appris que la requête préparée protège la base contre l'injection SQL, que `e()` protège la page contre la faille XSS, et que l'une ne remplace pas l'autre.

### Échange n° 7

- **Partie / niveau** : Partie 7, défi A (retour de prêt), niveau 3.
- **Essai seul avant le prompt** : J'ai commencé à coder la fonctionnalité de retour de prêt en m'appuyant sur les fichiers existants, puis j'ai demandé à Claude Code de m'aider à compléter et corriger l'implémentation.
- **Prompt envoyé (résumé)** : J'ai transmis à Claude Code la consigne du défi A et mon début de code afin qu'il m'aide à compléter la gestion du retour de prêt, avec la méthode POST et une transaction SQLite.
- **Réponse retenue** : L'IA a généré le code de `retour.php`, modifié `historique.php` et ajouté le bouton « Enregistrer le retour » dans l'historique des prêts en cours. Elle a également réalisé les captures de la section 7.
- **Réponse rejetée ou modifiée, avec la raison** : Réponse modifiée : après comparaison avec l'énoncé, j'ai demandé de déplacer le bouton dans `detail.php`, car il devait apparaître dans l'historique des prêts de la page détail.
- **Vérification effectuée** : L'IA a exécuté les tests de la section 7 à l'aide de commandes : retour valide, second envoi refusé (409), requête GET refusée (405), identifiant invalide (400) et prêt inexistant (409).
- **Apprentissage** : J'ai appris qu'une modification de données doit passer par POST et qu'une transaction SQLite permet de garantir que la date de retour est enregistrée et que l'équipement repasse à l'état « Disponible » ensemble.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| *Les 5 erreurs ci-dessous ont été ajoutées volontairement par l'IA, puis corrigées par elle (échange n° 2). Lignes de la version avec erreurs.* | | | |
| « L'adresse e-mail n'est pas valide. » alors que l'e-mail est correct (`formulaire.php`, ligne 188) | Le champ avait `name="mail"`, mais PHP lit `$_POST['email']` : la valeur reçue était vide. | `name="email"` | Vérifier que chaque `name` correspond à la clé lue dans `$_POST`. |
| « Le retour prévu ne peut pas être antérieur à la sortie. » alors que les dates sont correctes (`formulaire.php`, ligne 55) | Comparaison inversée : `date_retour > date_sortie`. | `date_retour < date_sortie` | Tester un cas valide et un cas invalide. |
| Aucun message : redirection vers `liste.php`, mais prêt non enregistré (`formulaire.php`, après l'`INSERT`) | `$pdo->commit()` manquait : la transaction était annulée à la fin du script. | Ajout de `$pdo->commit();` avant la redirection | Associer à chaque `beginTransaction()` un `commit()` et un `rollBack()`. |
| Aucun message : dates de sortie et de retour échangées dans la base (`formulaire.php`, lignes 87-88) | Les valeurs de `execute()` n'étaient pas dans l'ordre des colonnes de l'`INSERT`. | `date_sortie`, puis `date_retour` | Comparer l'ordre des `?` et des valeurs, ou utiliser des paramètres nommés. |
| Aucun message : le nom `"><script>alert(1)</script>` était inséré sans échappement dans la page, faille XSS (`formulaire.php`, ligne 183) | La valeur était affichée sans `e()`. | `<?= e($valeurs['emprunteur']) ?>` | Échapper avec `e()` toute donnée affichée en HTML. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, retour de prêt
- **Démarche suivie** : enregistrement du retour d'un prêt, avec un bouton affiché pour les prêts en cours dans l'historique de `detail.php` et dans `historique.php` (tous les prêts), et `retour.php` (traitement). Après le retour, on est redirigé vers la page de l'équipement.

  | Choix | Justification |
  |---|---|
  | Méthode POST | Une modification de données ne doit pas être déclenchée par une simple consultation d'URL. |
  | Vérification de l'état du prêt | Évite d'enregistrer plusieurs fois le même retour. |
  | Requête préparée | Protège contre les injections SQL. |
  | Transaction SQL | Garantit que les deux modifications sont effectuées ensemble ou annulées ensemble. |
  | `date('now', 'localtime')` en SQL | Permet d'enregistrer la date effective du retour. |

- **Résultat** (captures dans journal/seance-02/captures/) :

  | Test | Résultat |
  |---|---|
  | Retour du prêt n° 3 (Hery, PC-014) | La date du jour est enregistrée, PC-014 passe de « Prêté » à « Disponible » et le bouton disparaît de l'historique. |
  | Même retour envoyé une seconde fois | Refusé (code 409) : « Ce prêt n'existe pas ou son retour est déjà enregistré. » |
  | Ouverture directe de `retour.php` (GET) | Refusée (code 405), aucune modification. |
  | Identifiant absent ou `abc` | Refusé (code 400). |
  | Prêt inexistant (`999`) | Refusé (code 409). |

  Historique avant le retour, avec le bouton pour le prêt en cours :

  ![Historique avant le retour](captures/retour-1-avant.png)

  Historique après le retour :

  ![Historique après le retour](captures/retour-2-apres.png)

  Ouverture directe de `retour.php`, refusée :

  ![Refus de la requête GET](captures/retour-3-refus-get.png)

  Liste après le retour, PC-014 est « Disponible » :

  ![Liste après le retour](captures/retour-4-liste-apres.png)

  Page de l'équipement avant le retour, avec le bouton dans l'historique :

  ![Détail avant le retour](captures/retour-5-detail-avant.png)

  Page de l'équipement après le retour :

  ![Détail après le retour](captures/retour-6-detail-apres.png)

- **Limites constatées** :
  - Il n'y a pas de connexion utilisateur : n'importe qui peut enregistrer un retour.
  - Le formulaire n'a pas de jeton CSRF : un autre site pourrait faire envoyer la requête POST par le navigateur.
  - La date du retour est toujours celle du jour : on ne peut pas saisir un retour fait la veille, ni annuler un retour enregistré par erreur.
  - L'équipement redevient toujours « Disponible », même s'il est rendu en panne.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> Réponse : GET permet de récupérer ou d'afficher des informations. COmme afficher la liste des équipements disponibles.
 POST permet d'envoyer des données au serveur, par exemple prenvoyer le formulaire pour enregistrer un nouveau prêt.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Réponse : Une requête préparée permet de séparer le code SQL des données envoyées par l'utilisateur. Elle protège notamment contre les injections SQL, contrairement à la concaténation qui peut permettre de modifier une requête SQL.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Réponse : `htmlspecialchars` transforme les caractères spéciaux en entités HTML avant leur affichage. Cela permet d'éviter les attaques XSS, qui consistent à injecter du code HTML ou JavaScript malveillant dans une page.

**4. Pourquoi rediriger après un POST réussi ?**

> Réponse : Pour éviter que le formulaire soit soumis une deuxième fois lorsque l'utilisateur actualise la page. La redirection permet de revenir sur une page en GET après l'enregistrement.

**5. Différence entre `include` et `require`**

> Réponse : Les deux permettent d'intégrer un fichier PHP dans un autre. La différence est que `include` génère un avertissement si le fichier est introuvable, mais le script continue. `require` provoque une erreur bloquante et arrête l'exécution du script.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Réponse :
>
> - Le code HTML, PHP et SQL est parfois regroupé dans un même fichier, ce qui rend le code plus difficile à lire et à maintenir.
> - Certaines parties du code peuvent être répétées dans plusieurs pages, ce qui complique les modifications et augmente le risque d'incohérences.

---

## 9. Bilan

- **Une notion maintenant claire** : la différence entre la requête préparée, qui protège la base contre l'injection SQL, et `e()`, qui protège la page contre la faille XSS.
- **Une notion encore floue** : les codes HTTP, en particulier quand choisir 400, 405 ou 409.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `http_response_code($code);` (`retour.php`, ligne 7)
- **Part du travail assistée par l'IA** (estimation en %) : 50 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le tableau `$couleurs` (couleur de chaque état) est écrit deux fois, dans `liste.php` et dans `detail.php`.
  2. `formulaire.php` mélange tout dans un seul fichier : validation, requêtes SQL, transaction et HTML.
  3. Les requêtes SQL sont écrites directement dans les pages : si une colonne change de nom, il faut chercher dans plusieurs fichiers.
- **Question à poser en début de séance 3** : comment séparer les requêtes SQL, la validation et l'affichage pour ne plus tout avoir dans la même page ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☑ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☑ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☑ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☑ | ☐ |
| Échappement et failles XSS | ☐ | ☑ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans journal/seance-02/ du dépôt public
- [x] Captures dans journal/seance-02/captures/
- [x] Sources placées dans seance-02/, fichier `.sqlite` non versionné, commits poussés
- [x] Tag seance-02 créé et poussé
