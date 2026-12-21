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
| 21:00 | 1 | Complété les trous de `liste.html` (`lang="fr"`, `charset="UTF-8"`, `header`, `nav`, `main`, `footer`). Ajouté 3 équipements (états Disponible, En panne, Prêté). Page ouverte dans le navigateur et passée au validateur : 0 erreur. | Les liens « Voir » pointaient vers `details.html` (fichier inexistant) ; un état était écrit « En prêt » au lieu de « Prêté », et il manquait un état « En panne ». | Liens corrigés en `detail.html`, états alignés sur la consigne (Prêté, En panne). |
| 21:20 | 2 | Créé `formulaire.html` avec le même squelette que `liste.html` (en-tête, navigation, pied de page), formulaire placé dans `main`. Complété `name="emprunteur"`, `type="email"`, `type="date"`, `type="submit"`. Ajouté mes 4 équipements dans le `select`, avec `required` et une première option vide « -- Choisir un équipement -- ». Tests : champ vide → « Veuillez remplir ce champ » ; e-mail `abc` → « Veuillez inclure « @ » dans l'adresse e-mail » ; clic sur le label « E-mail » → le curseur va dans le champ. Validateur : 0 erreur. | J'avais d'abord collé le formulaire seul, sans le squelette de page, et oublié d'enregistrer le fichier. | Repris le squelette de `liste.html` et enregistré avant de tester. |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert meta viewport ? Pourquoi séparer thead et tbody ?**

> Réponse : la balise `meta viewport` permet d'adapter l'affichage d'une page web à la taille de l'écran de l'appareil utilisé.
> Les balises `thead` et `tbody` permettent d'organiser un tableau HTML en séparant son en-tête de son contenu.

**Partie 2 : quelle différence entre id et name ? Laquelle servira à PHP ?**

> Réponse : les attributs `id` et `name` permettent tous les deux d'identifier un élément HTML, mais ils n'ont pas le même rôle. `id` est un identifiant unique qui permet de reconnaître un élément HTML dans une page. `name` permet de donner un nom à une donnée pour qu'elle puisse être envoyée au serveur lors de la soumission d'un formulaire. C'est `name` qui servira à PHP : il est notamment utilisé pour récupérer les informations saisies.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :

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

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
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
