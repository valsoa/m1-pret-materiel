# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU002420 |
| **Système** (Windows, macOS, Linux et version) | Linux, Ubuntu 24.04.4 LTS |
| **Méthode d'installation** | Gestionnaire de paquets apt (PHP 8.4 déjà présent, ajout de `php-sqlite3`) |
| **Durée de l'installation** | 27 s (commande apt, de 08:58:31 à 08:58:58) |

## Résultats des tests

**Test 1, `php -v` :**

```text
PHP 8.4.28 (cli) (built: Nov 19 2026 20:03:32) (NTS)
Copyright (c) The PHP Group
Built by Ubuntu
Zend Engine v4.4.28, Copyright (c) Zend Technologies
    with Zend OPcache v8.4.28, Copyright (c), by Zend Technologies
```

**Test 2, extensions :**

```text
$ php -m | grep -iE "pdo|sqlite|mbstring"
mbstring
PDO
pdo_mysql
pdo_pgsql
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```text
PHP 8.4.28 fonctionne
SQLite OK : Vals
```

**Test 4, serveur intégré** (fonctionne : oui ou non) : oui

## Difficultés rencontrées

Aucune difficulté rencontrée : aucun message d'erreur pendant l'installation ni pendant les tests.

## Usage de l'IA (si utilisée)

Vérifier si la version de PHP déjà installée sur mon ordinateur respectait les exigences et les restrictions demandées pour la séance.
