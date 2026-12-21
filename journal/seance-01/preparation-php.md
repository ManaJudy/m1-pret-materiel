# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU003274 |
| **Système** (Windows, macOS, Linux et version) | Windows 11 Famille |
| **Méthode d'installation** | PHP fourni avec XAMPP, déjà installé (`C:\xampp\php`) |
| **Durée de l'installation** | Déjà installé, durée non mesurée |

## Résultats des tests

**Test 1, `php -v` :**

```
PHP 8.2.12 (cli) (built: Oct 24 2023 21:15:15) (ZTS Visual C++ 2019 x64)
Copyright (c) The PHP Group
Zend Engine v4.2.12, Copyright (c) Zend Technologies
    with Zend OPcache v8.2.12, Copyright (c), by Zend Technologies
    with Xdebug v3.5.3, Copyright (c) 2002-2026, by Derick Rethans
```

**Test 2, extensions :**

```
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```
PHP 8.2.12 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) : oui

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| Aucun message : `sqlite3` manquait dans la liste du test 2 | L'extension n'était pas activée dans `php.ini` | Ajout de `extension=sqlite3` dans `C:\xampp\php\php.ini` |

## Usage de l'IA (si utilisée)

L'assistant IA a lancé les quatre tests et, avec mon accord, activé `sqlite3` après une copie de sauvegarde de `php.ini`. Vérification : le test 2 affiche maintenant les trois extensions.
