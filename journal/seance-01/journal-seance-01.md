# Journal de la séance 1 : HTML, CSS et Bootstrap

| Champ | Valeur |
|---|---|
| **Numéro ETU** | ETU002420 |
| **Nom et prénom** | FANOMEZANTSOA Manoaniaina Valisoa |
| **Date** | 21-12-2026 |
| **Durée réelle** | 1 h 56 (de 21:00 à 22:56) |
| **Dépôt public** | https://github.com/valsoa/m1-pret-materiel |
| **Chemin de ce journal** | journal/seance-01/journal-seance-01.md |
| **Dernier commit** | f2eab24 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☑ | ☐ |
| Formulaire HTML | ☐ | ☑ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☑ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☑ | ☐ | ☐ |
| Tests responsive | ☑ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 21:00 | 1 | Complété les trous de `liste.html` (`lang="fr"`, `charset="UTF-8"`, `header`, `nav`, `main`, `footer`, lien `detail.html`). Ajouté 3 équipements (Disponible, En panne, Prêté). Validé sur validator.w3.org. | Les liens « Voir » pointaient vers `details.html` (fichier inexistant) et les états ne respectaient pas la consigne. | Corrigé les liens en `detail.html`, remplacé « En prêt » par « Prêté » et ajouté « En panne » : 0 erreur. |
| 21:20 | 2 | Créé `formulaire.html` avec le même squelette. Complété `name="emprunteur"`, `type="email"`, `type="date"`, `type="submit"`. Ajouté les équipements dans le `select` (avec `required` et une option vide par défaut). | J'avais collé le formulaire sans le squelette de page et oublié d'enregistrer. | Repris le squelette de `liste.html`. Testé : clic sur un label → focus sur le champ ; champ vide et e-mail sans « @ » bloqués par la validation native. 0 erreur au validateur. |
| 21:35 | 3 | Ajouté Bootstrap 5.3.3 (CSS avant `style.css`, bundle JS avant `</body>`) dans `liste.html` et `formulaire.html`. Navbar `navbar-expand-lg navbar-dark bg-dark` avec marque, liens, bouton de repli et lien courant `active` + `aria-current="page"`. Contenu dans `container my-4`. Tableau `table table-striped table-hover`, états en `badge bg-success / bg-warning / bg-danger`, bouton « Voir » `btn btn-outline-primary btn-sm`. Formulaire en `form-label` / `form-control` / `form-select`, dates dans `row` + `col-md-6`, bouton `btn btn-primary`. Pied de page `text-center text-muted border-top py-3 mt-5`. Aucun CSS personnalisé. | En testant en largeur mobile, le tableau de la page liste débordait d'environ 107 px sur la droite. | Placé le tableau dans un bloc `<div class="table-responsive">` de Bootstrap : le tableau défile horizontalement dans son cadre, la page ne déborde plus. |
| 22:05 | 4 | Tests de `liste.html` et `formulaire.html` en mode appareil (F12) à 360, 768 et 1280 px. 6 captures rangées dans `journal/seance-01/captures/`. Vérifié le seuil de repli de la navigation en élargissant la fenêtre. | Le tableau de la page liste débordait sur mobile (voir partie 3). | Déjà corrigé avec `table-responsive` ; rendu correct aux trois largeurs : menu replié à 360 et 768 px, dates côte à côte à 768 et 1280 px. |
| 22:13 | 5 | Créé `detail.html` avec le même squelette (Bootstrap, navbar, pied de page). Lien « ← Retour à la liste », fiche de l'équipement en `card` (titre VP-001 · Vidéoprojecteur et badge `bg-success` alignés avec `d-flex justify-content-between align-items-center`), salle et année d'achat, bouton « Emprunter » `btn btn-primary` vers `formulaire.html`, historique en `list-group`. Lien « Voir » de la liste relié à cette page. | — | — |
| 22:26 | 6 | Défi B (charte ITU) : redéfinition des couleurs dans `style.css`, sans modifier les pages HTML. | Changer `--bs-primary` ne suffisait pas : les pastilles restaient vertes d'origine, les boutons et le halo de focus des champs gardaient le bleu Bootstrap. | Redéfini aussi les versions `-rgb`, les variables `--bs-btn-*` de `.btn-primary` et `.btn-outline-primary`, et le focus de `.form-control` / `.form-select`. |

### Questions posées par le TP

**Partie 1 : à quoi sert meta viewport ? Pourquoi séparer thead et tbody ?**

> Réponse : la balise `meta viewport` permet d'adapter l'affichage d'une page web à la taille de l'écran de l'appareil utilisé.
> Les balises `thead` et `tbody` permettent d'organiser un tableau HTML en séparant son en-tête de son contenu.

**Partie 2 : quelle différence entre id et name ? Laquelle servira à PHP ?**

> Réponse : les attributs `id` et `name` permettent tous les deux d'identifier un élément HTML, mais ils n'ont pas le même rôle. `id` est un identifiant unique qui permet de reconnaître un élément HTML dans une page. `name` permet de donner un nom à une donnée pour qu'elle puisse être envoyée au serveur lors de la soumission d'un formulaire. C'est `name` qui servira à PHP : il est notamment utilisé pour récupérer les informations saisies.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie en dessous de 992 px (en dessous de 992 px, on voit le bouton menu ; à partir de 992 px, les liens s'affichent en ligne). C'est la classe `navbar-expand-lg` qui fixe ce seuil : `lg` correspond au palier de 992 px de Bootstrap.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : environ 15 min. Trous du squelette remplis et 4 équipements ajoutés, sans être sûr que tout respectait la consigne.
- **Prompt envoyé** : « Relis mon fichier `liste.html` et dis-moi s'il respecte la consigne de la partie 1. »
- **Réponse retenue** (résumé) : la structure était correcte, mais les liens « Voir » pointaient vers `details.html` au lieu de `detail.html`, l'état « En prêt » devait s'appeler « Prêté », et il manquait un équipement « En panne ».
- **Réponse rejetée ou modifiée**, avec la raison : la remarque sur l'indentation du `tbody` n'a pas été appliquée, elle ne change rien au rendu ni à la validation.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : relecture de la consigne, clic sur les liens dans le navigateur, validateur : 0 erreur.
- **Apprentissage** (une phrase, avec vos mots) : un lien vers un fichier mal nommé ne provoque pas d'erreur au validateur, il faut cliquer dessus pour s'en rendre compte.

### Échange n° 2

- **Partie / niveau** : Partie 2, niveau 1
- **Essai seul avant le prompt** : environ 5 min. Formulaire collé dans `formulaire.html`, sans le squelette de page, et fichier pas enregistré.
- **Prompt envoyé** : « Vérifie mon fichier `formulaire.html`. »
- **Réponse retenue** : il manquait le squelette (`head`, `header`, `nav`, `main`, `footer`) ; des indices pour trouver chaque trou sans donner la réponse.
- **Réponse rejetée ou modifiée** : aucune. J'ai complété les trous moi-même et ajouté de ma propre initiative `required` et une option vide dans le `select`.
- **Vérification effectuée** : tests dans le navigateur (champ vide, e-mail `abc`, clic sur un label) et validateur : 0 erreur.
- **Apprentissage** : avec `required` et `type="email"`, le navigateur vérifie le formulaire tout seul, sans JavaScript.

### Échange n° 3

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** : environ 20 min. Bootstrap ajouté et appliqué aux deux pages à l'aide de la documentation.
- **Prompt envoyé** : « Quelles sont les classes Bootstrap essentielles à utiliser ? Est-ce que mon travail suit les consignes ? »
- **Réponse retenue** : une liste des classes par élément (navbar, conteneur, tableau, badges, boutons, formulaire, pied de page) et une vérification point par point du cahier des charges : tout était conforme, sans CSS personnalisé.
- **Réponse rejetée ou modifiée** : les améliorations facultatives proposées (`h1` au lieu de `h2`, `text-body-secondary` au lieu de `text-muted`, `text-bg-warning`) n'ont pas été appliquées, le code fonctionnait et respectait déjà la consigne.
- **Vérification effectuée** : comparaison avec le cahier des charges du TP et tests dans le navigateur.
- **Apprentissage** : chaque élément du cahier des charges correspond à un composant précis de la documentation Bootstrap.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Liens « Voir » vers une page introuvable | Faute de frappe : `details.html` au lieu de `detail.html` | Correction des 4 liens | Vérifier le nom exact des fichiers avant d'écrire un lien |
| Tableau de la page liste qui déborde de 107 px sur mobile | Le tableau à 4 colonnes est plus large que l'écran | Tableau placé dans `<div class="table-responsive">` | Tester chaque page en largeur mobile dès qu'on ajoute un tableau |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, charte ITU (bleu `#222E76`, vert `#76B729`)
- **Démarche suivie** :
  1. Dans `style.css`, chargé **après** `bootstrap.min.css` (donc prioritaire), j'ai redéfini dans `:root` les variables `--bs-primary` et `--bs-success`, ainsi que leur version `-rgb` (`34, 46, 118` et `118, 183, 41`). Bootstrap utilise la version `-rgb` dans des classes comme `bg-success` (pour gérer la transparence) : sans elle, les pastilles restaient vertes d'origine.
  2. J'ai aussi changé `--bs-link-color` pour que le lien « ← Retour à la liste » soit bleu ITU.
  3. Constat : changer `--bs-primary` ne suffit pas pour les boutons. Dans le fichier compilé de Bootstrap, `.btn-primary` et `.btn-outline-primary` ont leurs propres variables (`--bs-btn-bg`, `--bs-btn-border-color`, `--bs-btn-hover-bg`…) avec le bleu d'origine écrit en dur. Je les ai redéfinies dans ces deux classes, avec un bleu un peu plus foncé au survol (`#1D2764`).
  4. Même problème pour le halo autour des champs du formulaire quand on clique dedans (`:focus`) : je l'ai redéfini sur `.form-control:focus` et `.form-select:focus`.
  5. Aucune page HTML n'a été modifiée : tout le changement tient dans `style.css`.
- **Résultat** (captures dans journal/seance-01/captures/) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

- `<header>` : en-tête de la page ou d'une section (logo, titre, introduction).
- `<nav>` : bloc de liens de navigation principaux.
- `<main>` : contenu principal, unique dans la page.
- `<footer>` : pied de page (contact, mentions légales, copyright).

**2. Pourquoi associer label et champ avec for et id ?**

Associer un `<label>` à un champ avec `for` et `id` permet de relier le texte explicatif au champ de formulaire correspondant. Lorsqu'on clique sur « Adresse e-mail », le curseur se place automatiquement dans le champ.

**3. Effet de col-md-6 à 500 px, puis à 900 px**

Le point de rupture `md` commence à 768 px.

- À 500 px : la règle ne s'applique pas. La colonne prend 100 % de la largeur et les colonnes s'empilent.
- À 900 px : la colonne occupe 6 parts sur 12, soit 50 % de la ligne. Deux colonnes tiennent donc côte à côte.

**4. Différence entre container et container-fluid**

- `container` : contenu centré, avec une largeur maximale qui change à chaque point de rupture.
- `container-fluid` : 100 % de la largeur disponible, quelle que soit la taille de l'écran.

**5. Priorité entre style.css et Bootstrap pour une même propriété**

`style.css` l'emporte, à condition que les deux règles aient la même spécificité.

**6. Intérêt et coût d'un framework CSS**

- **Intérêt** : développement rapide, grille responsive et composants prêts à l'emploi, cohérence visuelle, bonne compatibilité entre navigateurs.
- **Coût** : fichiers plus lourds avec du CSS souvent inutilisé, classes à apprendre, HTML chargé, sites qui se ressemblent, personnalisation parfois pénible et dépendance à l'outil.

---

## 7. Bilan

- **Une notion maintenant claire** : je comprends maintenant comment associer un label à un champ de formulaire avec les attributs `for` et `id`.
- **Une notion encore floue** : les classes utilitaires d'espacement de Bootstrap (`mb-3`, `my-4`, `py-3`, `mt-5`) : je les utilise, mais je ne sais pas encore choisir la bonne valeur sans tester. Le rôle exact de `row` autour des colonnes reste aussi à approfondir.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `seance-01/formulaire.html`, ligne 84, `<div class="col-md-6 mb-3">` : je sais que `col-md-6` met les deux dates côte à côte à partir de 768 px, mais je ne saurais pas expliquer précisément ce que fait `mb-3` ni pourquoi il faut un `row` autour.
- **Part du travail assistée par l'IA** (estimation en %) : environ 45 %. L'IA m'a aidé à compléter et corriger le code, à comprendre les classes Bootstrap et à résoudre les difficultés rencontrées. J'ai également relu les propositions, posé des questions et essayé de comprendre les corrections.
- **Question à poser en début de séance 2** : comment connecter un formulaire HTML à PHP pour récupérer et traiter les informations saisies par un utilisateur ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☑ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☑ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☑ | ☐ |
| Tests responsive | ☐ | ☐ | ☑ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans journal/seance-01/ du dépôt public
- [x] Captures à 360, 768 et 1280 px dans journal/seance-01/captures/
- [x] Sources placées dans seance-01/, commits poussés
- [x] Tag seance-01 créé et poussé
