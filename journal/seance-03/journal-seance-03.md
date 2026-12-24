# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003274 |
| **Nom et prénom** | JEAN FRANCOIS Manakasina Judicaël |
| **Date** | 24/12/2026 |
| **Durée réelle** | Environ 50 min |
| **Dépôt public** | https://github.com/ManaJudy/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | `37fae4b` (dernier commit de code) |
| **Système et version de PHP** | Windows 11, PHP 8.2.12 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☑ | ☐ |
| Écrire une expression régulière simple | ☐ | ☑ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☑ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☑ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☑ | ☐ | ☐ |

Les trois défauts de la séance 2, et ce qu'ils deviennent :

1. Chaque page répétait les `require`, la connexion et les variables de l'en-tête : corrigé, c'est écrit une seule fois.
2. `formulaire.php` mélangeait la validation, le SQL et le HTML : corrigé en partie. Le HTML est dans un gabarit et la validation dans sa fonction, mais le SQL reste dans les actions.
3. Le tableau `$couleurs` était écrit deux fois : corrigé, il est remplacé par `classe_etat()`.

---

## 2. Journal des étapes

| Heure du commit | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 22:40 | 1 | Dossier `public/`, configuration, connexion unique, chemin courant | Aucune | — |
| 22:40 | 2 | Table des routes et routeur, testés avec des actions provisoires | Aucune | — |
| 22:42 | 3 | Pages migrées en actions et gabarits, mise en page commune | L'affichage et le traitement du formulaire ont besoin du même code | Fonctions partagées : `afficher_formulaire()`, `equipements_disponibles()` |
| Sans commit | 4 | Tests du routeur avec `curl` | Aucune | Aucune correction nécessaire |
| Sans commit | 5 | Base exposée dans `public/`, puis remise dans `data/` | Aucune | — |
| 22:43 | 6 | Défi A : routes à paramètres nommés | `preg_match` range chaque capture sous son nom et sous un numéro | `array_filter` ne garde que les noms |

Observation de la partie 1 : l'URI et le chemin changent à chaque adresse, la partie « Requête » n'est remplie que s'il y a un `?`, et la méthode reste `GET`.

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Sans `rtrim`, `/equipements/` donne une erreur 404, car le motif de la route n'accepte rien après `/equipements`. Avec `rtrim`, les deux adresses affichent la même page. `public/` est la racine pour que le navigateur n'accède qu'à `index.php`, au CSS, aux polices et aux images, jamais à la base ni au code.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> `...` déballe le tableau en arguments : `['id' => 3]` devient `action_detail(id: 3)`. 404 veut dire que l'adresse n'existe pas ; 405, qu'elle existe, mais pas avec cette méthode. On sait donc s'il faut corriger l'adresse ou la méthode. L'URL ne donne que du texte : on convertit une seule fois, et chaque action reçoit directement un entier.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Un seul : `public/index.php`. Tous les autres sont hors de `public/`. Chaque ancienne page refaisait `require 'inc/db.php'` et ouvrait sa connexion. Elle incluait aussi l'en-tête et le pied de page, et définissait `$titre` et `$pageActive`.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Je ne les mets jamais dans le dossier servi par le serveur web. Les mots de passe ne vont pas non plus dans git.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, accueil | Oui |
| `GET /equipements/` | 200, liste : la barre finale est ignorée | Oui |
| `GET /equipements/3?q=x` | 200, fiche du Raspberry Pi : `q` ne fait pas partie du chemin | Oui |
| `GET /equipements/999` | 404 : la route existe, mais pas l'équipement | Oui |
| `GET /equipements/abc` | 404 : `abc` n'est pas un nombre, aucune route ne correspond | Oui |
| `POST /equipements` | 405, avec l'en-tête `Allow: GET` | Oui |
| `GET /prets/3/retour` | 405, avec l'en-tête `Allow: POST` | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 302 vers `/equipements/2`, rien n'est modifié : un double clic est sans conséquence | Oui |
| `GET /index.php` | 404 : le fichier s'exécute, mais aucune route ne correspond | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8123/pret.sqlite`, code 200. Le fichier entier est téléchargé (20 480 octets).
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois
- **Explication du risque** : le serveur envoie tel quel un fichier qui n'est pas du PHP. Toute personne qui devine l'adresse obtient les noms et les e-mails des emprunteurs.
- **Règle d'architecture retenue** : seuls les fichiers destinés au navigateur vont dans `public/` ; tout le reste est en dehors.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

Le code a été écrit par moi et un assistant IA à partir de mes choix de conception. Il m'a présenté des options pour chaque point, avec une recommandation, et j'ai validé ; les décisions et leurs raisons sont dans `seance-03/CONCEPTION.md`.

Je n'ai pas posé de question technique pendant cette séance.

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `The requested resource /liste.php was not found on this server.` (page du serveur intégré, pas de l'application) | Quand l'adresse contient un point et que le fichier n'existe pas, le serveur intégré répond lui-même 404, sans exécuter `index.php` | Aucune : limite notée dans `CONCEPTION.md`, et défi D écarté | Utiliser des adresses sans extension |

Aucune erreur PHP ou SQL pendant la séance.

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, routes à paramètres nommés
- **Démarche suivie** : les routes s'écrivent `/equipements/{id}`. La fonction `motif()` remplace `{id}` par `(?<id>\d+)` pour obtenir l'expression régulière. Le routeur garde les captures nommées, les convertit en entiers et les passe à l'action comme arguments nommés.
- **Résultat** (captures dans `journal/seance-03/captures/`) : la table des routes se lit sans connaître les expressions régulières, et les tests de la partie 4 donnent les mêmes résultats. Exemples : `detail-pret-enregistre-1280.png`, `erreur-404-1280.png`, `erreur-405-1280.png`.
- **Limites constatées** : un paramètre est toujours un nombre entier, et le nom entre accolades doit être celui du paramètre de l'action.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

Réponses données pendant un quiz, corrigées et complétées avec l'assistant.

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> C'est un seul fichier qui reçoit toutes les requêtes et appelle la bonne action selon la méthode et le chemin. En séance 2, chaque page était un point d'entrée et répétait les mêmes inclusions et la connexion.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Pour que le navigateur n'accède qu'à `index.php`, au CSS, aux polices et aux images, jamais à la base ni au code.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> L'adresse demandée, sans le domaine mais avec les paramètres. On isole le chemin avec `parse_url(..., PHP_URL_PATH)`, puis `rtrim` enlève la barre finale.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 : l'adresse n'existe pas. 405 : elle existe, mais pas avec cette méthode.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` met l'affichage en mémoire au lieu de l'envoyer au navigateur. `ob_get_clean()` récupère ce texte et vide la mémoire. Le texte est ensuite placé dans `layout.php`.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Le SQL est écrit directement dans les actions, mélangé à leur logique. Les actions sont des fonctions globales, toutes dans le même fichier.

---

## 9. Bilan

- **Une notion maintenant claire** : la mise en tampon, avec `ob_start()` et `ob_get_clean()`
- **Une notion encore floue** : aucune
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune
- **Part du travail assistée par l'IA** (estimation en %) : 50 %
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Le SQL est écrit directement dans les actions, mélangé à leur logique.
  2. Les actions sont des fonctions globales, toutes dans le même fichier.
  3. Rien n'est organisé par objet : équipements et prêts sont mélangés dans `actions.php`.
- **Question à poser en début de séance 4** : en MVC, la validation d'un prêt va-t-elle dans le contrôleur ou dans le modèle ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☑ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☑ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☑ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☑ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☑ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
