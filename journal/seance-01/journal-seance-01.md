# Journal de la séance 1 : HTML, CSS et Bootstrap

| Champ | Valeur |
|---|---|
| **Numéro ETU** | ETU002420 |
| **Nom et prénom** | FANOMEZANTSOA Manoaniaina Valisoa |
| **Date** | 21-12-2026 |
| **Durée réelle** | début 21:00 (fin à compléter) |
| **Dépôt public** | https://github.com/valsoa/m1-pret-materiel |
| **Chemin de ce journal** | journal/seance-01/journal-seance-01.md |
| **Dernier commit** | |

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

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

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

**2. Pourquoi associer label et champ avec for et id ?**

**3. Effet de col-md-6 à 500 px, puis à 900 px**

**4. Différence entre container et container-fluid**

**5. Priorité entre style.css et Bootstrap pour une même propriété**

**6. Intérêt et coût d'un framework CSS**

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans journal/seance-01/ du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans journal/seance-01/captures/
- [ ] Sources placées dans seance-01/, commits poussés
- [ ] Tag seance-01 créé et poussé
