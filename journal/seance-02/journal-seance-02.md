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
| 13:50 | 2 | Remplacé le tableau statique de `liste.php` par un tableau alimenté par la base (`query`, `fetchAll`, `foreach`, `e()`). Les 4 équipements de la base s'affichent, triés par référence. | Comprendre pourquoi on met `(int)` devant `$eq['id']`. | `(int)` convertit la valeur de `id` en entier : le lien vers `detail.php` contient donc toujours un nombre. |
| 14:10 | 3 | J'ai commencé par étudier le cahier des charges de `formulaire.php`. J'ai écrit le traitement PHP à partir de ce cahier des charges, avec l'aide de l'IA pour la syntaxe. J'ai ensuite relu le code et effectué les 6 tests dans le navigateur. Tous les résultats étaient conformes. | Comprendre pourquoi il faut vérifier les données côté serveur alors que le formulaire a déjà `required`. | Question posée à l'IA (échange n° 3) et comparaison avec mes tests : `required` est vérifié par le navigateur et peut être contourné. Le serveur, lui, refuse l'équipement modifié dans les outils de développement. |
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

> Réponse : Non, le résultat ne serait pas le même.
>
> - **Avec redirection** : après l'envoi, le navigateur va sur `liste.php` avec une requête GET. F5 recharge seulement la liste, aucun nouveau prêt n'est enregistré.
> - **Sans redirection** : le navigateur reste sur la réponse du POST. F5 propose de renvoyer le formulaire, donc de refaire l'enregistrement. Dans mon application, le second envoi serait quand même refusé, car l'équipement est déjà passé à « Prêté ».

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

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

- **Partie / niveau** : Partie 3 (formulaire), exercice de débogage
- **Essai seul avant le prompt** : aucun. J'ai demandé directement à l'IA d'expliquer puis de corriger les fautes.
- **Prompt envoyé** : j'ai demandé à l'IA (Claude Code) d'ajouter volontairement quelques fautes dans `formulaire.php` pour mieux apprendre, puis « c'est quoi l'erreur ? », puis de les corriger et de les noter dans ce journal.
- **Réponse retenue** : l'IA a ajouté 5 fautes : mauvais attribut `name`, comparaison de dates inversée, `commit()` manquant, valeurs de l'`INSERT` dans le mauvais ordre, `e()` manquant. Elle a expliqué la première, puis corrigé les 5. Le détail est dans la section 6.
- **Réponse rejetée ou modifiée** : aucune. J'ai gardé les corrections proposées.
- **Vérification effectuée** : tests exécutés par l'IA sur une copie du projet après correction. Un retour antérieur à la sortie est refusé ; un prêt valide est enregistré avec les bonnes dates, l'équipement passe à « Prêté » et la page redirige vers `liste.php` ; la balise `<script>` saisie comme nom est échappée. Je n'ai pas encore refait ces tests moi-même dans le navigateur.
- **Apprentissage** : une page peut contenir une erreur sans afficher de message. Il faut donc tester le formulaire et vérifier ce qui est vraiment enregistré dans la base.

### Échange n° 3

- **Partie / niveau** : Partie 3 (validation du formulaire)
- **Essai seul avant le prompt** (durée, résultat) : durée non notée. J'avais déjà testé le formulaire (section 3) : en modifiant la valeur de l'équipement dans les outils de développement, j'ai vu que le serveur refusait l'enregistrement. Je savais aussi depuis la séance 1 que `required` est vérifié par le navigateur, mais je n'avais pas encore rédigé d'explication complète.
- **Prompt envoyé** : « Pourquoi faut-il vérifier les données côté serveur même si le formulaire possède des attributs HTML comme `required` ? »
- **Réponse retenue** (résumé) : `required` et `type="email"` sont vérifiés par le navigateur, donc côté utilisateur. On peut les contourner : supprimer l'attribut dans les outils de développement, ou envoyer une requête POST sans passer par le formulaire (avec `curl` par exemple). Ils servent à aider l'utilisateur, pas à protéger l'application. Seul le serveur peut garantir que les données sont correctes avant l'enregistrement. Il vérifie aussi ce que `required` ne peut pas vérifier : une date de retour qui n'est pas antérieure à la sortie, un équipement encore disponible dans la base.
- **Réponse rejetée ou modifiée**, avec la raison : aucune. J'ai gardé la réponse proposée.
- **Vérification effectuée** : comparaison avec les tests de la section 3. En modifiant la valeur du champ `equipement` dans les outils de développement, le serveur refuse l'enregistrement et affiche « Choisissez un équipement disponible. ». Dans `formulaire.php`, chaque champ obligatoire est bien contrôlé en PHP avant l'`INSERT`.
- **Apprentissage** (une phrase, avec vos mots) : `required` aide l'utilisateur à bien remplir le formulaire, mais on peut le contourner ; c'est la vérification en PHP qui protège les données.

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
