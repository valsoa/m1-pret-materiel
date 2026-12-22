# Journal de la séance 2 : PHP à l'ancienne et SQLite

| Champ | Valeur |
|---|---|
| **Numéro ETU** | ETU002420 |
| **Nom et prénom** | FANOMEZANTSOA Manoaniaina Valisoa |
| **Date** |22-12-2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/valsoa/m1-pret-materiel |
| **Chemin de ce journal** | journal/seance-02/journal-seance-02.md |
| **Dernier commit** | |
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
|13h50 | 2 | Remplacé le tableau statique de `liste.php` par un tableau alimenté par la base (`query`, `fetchAll`, `foreach`, `e()`)> . Les 4 équipements de la base s'affichent, triés par référence. | Comprendre pourquoi on met `(int)` devant `$eq['id']`. | `(int)` convertit la valeur de `id` en entier : le lien vers `detail.php` contient donc toujours un nombre. |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |
| | 7 | | | |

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

> Réponse :

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | | |
| E-mail invalide | | |
| Retour antérieur à la sortie | | |
| Prêt valide : prêt enregistré, état de l'équipement modifié | | |
| Actualisation (F5) après enregistrement | | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | | |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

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

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans journal/seance-02/captures/) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> Réponse :

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Réponse :

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Réponse :

**4. Pourquoi rediriger après un POST réussi ?**

> Réponse :

**5. Différence entre `include` et `require`**

> Réponse :

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Réponse :

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans journal/seance-02/ du dépôt public
- [ ] Captures dans journal/seance-02/captures/
- [ ] Sources placées dans seance-02/, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag seance-02 créé et poussé
