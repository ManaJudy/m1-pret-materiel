# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003274 |
| **Nom et prénom** | JEAN FRANCOIS Manakasina Judicaël |
| **Date** | 30/12/2026 |
| **Durée réelle** | Environ 2 h |
| **Dépôt public** | https://github.com/ManaJudy/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | `eee2fd3` (dernier commit de code) |
| **Système et version de Composer et PHP** | Windows 11, Composer 2.11.4, PHP 8.2.12, Flight 3.19.6 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☑ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☑ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☑ | ☐ |
| Lire le code source d'une bibliothèque | ☑ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☑ | ☐ | ☐ |

Les trois éléments de code écrits à la main notés à la fin de la séance 4, et ce qu'ils deviennent :

1. Le routeur (`Router`) : remplacé par Flight.
2. La lecture de la requête (`Request`) : remplacée par `Flight::request()`.
3. Le petit outil de tests (`verifier()`) : gardé, Flight ne fournit pas d'outil de tests.

---

## 2. Journal des étapes

| Heure du commit | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 01:57 | 1 | Installation de Flight avec Composer, chargement PSR-4, `app/autoload.php` supprimé | `composer init` écrit mon adresse e-mail dans `composer.json`, qui est public | Bloc `authors` retiré |
| 01:57 | 2 | Point d'entrée, premières routes, `afficher()`, `erreur()`, `texte()`, contrôleurs Accueil et Équipement | La ligne du TP pour lire `q` provoque une erreur 500 avec `?q[]=x` | Fonction d'aide `texte()` |
| 01:58 | 3 | Prêts, pages 404 et 405, `Router`, `Request` et `Controller` supprimés | Par défaut, `GET /prets/3/retour?_method=POST` enregistre le retour | `flight.allow_method_override` à `false` |
| — | 4 | Tableau de comparaison (fin de la section 2) | Aucune | — |
| — | 5 | Lecture de `Route.php`, `Router.php` et `Engine.php` (section 4) | Aucune | — |
| 01:58 | 6 | Défi C : page d'erreur 500 et journal des erreurs | Si la mise en page est en panne, un morceau de page partait à la place du message | L'affichage en mémoire est effacé avant (section 6) |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> `composer.lock` contient la version exacte de chaque bibliothèque installée, ici Flight 3.19.6. On le versionne pour que tout le monde ait les mêmes versions. `composer install` installe les versions notées dans ce fichier (et le crée s'il n'existe pas). `composer update` cherche les versions les plus récentes permises par `composer.json` (ici `^3.19`), puis réécrit `composer.lock`.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> C'est Flight qui le crée, au moment où la route est appelée. Dans la route, on écrit seulement la classe et le nom de la méthode, sans `new` : `[EquipementController::class, 'detail']`. Avec `int $id`, on obtient une erreur 500, même pour `/equipements/2` :
>
> `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in ...\vendor\flightphp\core\flight\core\Dispatcher.php on line 344`
>
> L'identifiant tiré de l'adresse est une chaîne, et le fichier de Flight qui appelle la méthode est en `strict_types=1` : PHP refuse donc de convertir `"2"` en entier. La méthode reçoit une chaîne et la convertit elle-même.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Flight prend en charge le routage, la lecture de la requête, le rendu des vues et les redirections. Il me reste les modèles (accès à la base et règles de prêt), la vérification des données reçues (`texte()`, `Pret::valider()`), les gabarits et les pages d'erreur.
>
> | Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
> |---|---|---|---|
> | Lecture de la méthode et du chemin | `Request::methode()`, `Request::chemin()` | `Flight::request()->method` et `->url` | 10 |
> | Correspondance des routes | `Router::repartir()`, `Router::motif()` | `Flight::route()`, `Flight::start()` | 35 |
> | Paramètres d'URL | `{id}`, converti par le routeur avec `intval` | `@id:[0-9]+`, chaîne convertie par le contrôleur | 5 |
> | Lecture de GET et POST | `Request::get()`, `Request::post()` | `Flight::request()->query` et `->data`, contrôlés par `texte()` | 15 |
> | Rendu des vues | `Controller::vue()` | `Flight::render()`, appelé deux fois par `afficher()` | 15 |
> | Réponses 404 et 405 | Fin de `repartir()`, `Controller::erreur()` | `Flight::map()` avec `notFound` et `methodNotFound`, et `erreur()` | 15 |
> | Redirection | `Controller::rediriger()`, code 302 | `Flight::redirect()`, code 303 | 5 |
> | Chargement des classes | `app/autoload.php` | `vendor/autoload.php`, 5 lignes dans `composer.json` | 13 |
>
> Au total, 175 lignes de PHP sont supprimées ou remplacées et 111 sont ajoutées, page d'erreur 500 comprise : 64 lignes de moins. En échange, le projet dépend d'une bibliothèque d'environ 6 600 lignes.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Une redirection répond 303 par défaut, alors que mon routeur répondait 302. Flight accepte aussi `HEAD` et `OPTIONS`, que mon routeur refusait avec une erreur 405. Le code source montre ce qui se passe vraiment, même les détails qu'on ne pense pas à chercher dans une documentation. Par exemple, on y voit que `halt()` fait un `exit` alors que `redirect()` n'en fait pas.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil | Oui |
| `GET /equipements/2` | 200, fiche de l'équipement | Oui |
| `GET /equipements/abc` | 404, « Page introuvable. » : aucune route ne correspond | Oui |
| `GET /equipements/999` | 404, « Aucun équipement ne correspond à cette adresse. » | Oui |
| `POST /prets/nouveau` avec des données invalides | 200, formulaire avec les erreurs et les valeurs saisies ; rien n'est enregistré | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 vers `/equipements/1?ok=1` (302 à la séance 4) | Oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405, `Allow: POST, OPTIONS` | Oui |
| `php tests/modeles.php` | 26 vérifications réussies sur 26 | Oui |

J'ai aussi comparé 60 requêtes entre les séances 4 et 5 : 12 écarts, tous dus à Flight (303 au lieu de 302, en-tête `Allow`, `HEAD` et `OPTIONS` acceptés, `//equipements` en 404).

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : `flight/net/Route.php`, lignes 151 à 163, dans `matchUrl()`. `/equipements/@id:[0-9]+` devient `/equipements/(?P<id>[0-9]+)/?`, testé ligne 167. C'est la même idée que `{id}` dans mon routeur ; le `/?` final accepte une barre à la fin de l'adresse.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405. `flight/net/Router.php` retient ligne 287 la route dont le chemin correspond mais pas la méthode. `flight/Engine.php` la vérifie lignes 701 et 702, puis appelle `methodNotFound()`. La version de Flight écrit le code 405 ligne 917 ; je l'ai remplacée pour garder ma mise en page.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303, écrit dans `_redirect()`, `flight/Engine.php` ligne 928. La séance 4 répondait 302, le code que PHP envoie avec `header('Location: ...')`. Le 303 dit clairement au navigateur de charger la nouvelle page avec `GET`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

Le code a été écrit par moi et un assistant IA à partir de mes choix de conception. Il m'a présenté des options pour chaque point, avec une recommandation, et j'ai tranché ; les décisions et leurs raisons sont dans `seance-05/CONCEPTION.md`. Pour lire les champs de la requête, j'avais d'abord choisi de répéter la ligne du TP, puis j'ai préféré la fonction `texte()`. J'ai finalement suivi ses quatre recommandations.

Je n'ai pas posé de question technique pendant cette séance.

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `EquipementController::detail(): Argument #1 ($id) must be of type int, string given` (`Dispatcher.php`, ligne 344), provoquée pour répondre au TP | Flight transmet une chaîne depuis un fichier en `strict_types=1` | `detail(string $id)`, puis `(int) $id` | Se rappeler qu'un paramètre d'URL est toujours un texte |
| Aucun message : la page 500 s'affichait coupée au milieu du HTML quand `layout.php` était en panne | Le début de la page, resté en mémoire, partait avant le message d'erreur | `effacer_affichage()` avant `Flight::halt()` (`config/routes.php`) | Tester aussi une panne de la page d'erreur elle-même |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C, page d'erreur générale
- **Démarche suivie** : par défaut, Flight affiche « 500 Internal Server Error » et n'écrit la cause nulle part. `Flight::map('error', ...)` écrit maintenant la date, la requête et l'exception dans `data/erreurs.log`, puis affiche la page d'erreur sans détail technique. J'ai testé quatre pannes : table absente, dossier `data/` absent, vue en panne et mise en page en panne.
- **Résultat** (captures dans `journal/seance-05/captures/`) : `erreur-500-1280.png`. Les quatre pannes donnent un code 500, sans détail dans la page, et la cause est dans le journal ou dans le terminal.
- **Limites constatées** : une erreur survenue avant `Flight::start()` n'est pas attrapée, et le fichier `erreurs.log` grossit sans limite.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

Réponses données pendant un quiz, corrigées et complétées avec l'assistant.

**1. Apport de Composer à un projet PHP**

> Il télécharge les bibliothèques et leurs bonnes versions, note ces versions dans `composer.lock` et crée le chargeur de classes (PSR-4). Je n'ai plus de chargeur à écrire.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> `composer.lock` garantit que tout le monde a les mêmes versions. `vendor/` se recrée avec `composer install`, donc il est inutile de le versionner.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Il cherche parmi les routes `GET`, dans l'ordre, celle dont le motif correspond à l'adresse, par exemple `/equipements/@id:[0-9]+`. Puis il crée `EquipementController` et appelle `detail()`. `$id` est le morceau de l'adresse capturé par `@id`, donc le texte `"2"`.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Une redirection répond 303 par défaut, alors que mon routeur répondait 302.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> La vérification des données reçues (`texte()`, `Pret::valider()`), et l'accès à la base avec les règles de prêt (les modèles).

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Pour : il fournit déjà le routeur et la lecture de la requête, donc il y a moins de code à écrire. Contre : le projet dépend d'une bibliothèque, avec des réglages par défaut parfois gênants, comme `?_method=POST` qui permet à un simple lien de modifier la base.

---

## 9. Bilan

- **Une notion maintenant claire** : lire le code source d'une bibliothèque, que je n'avais jamais fait
- **Une notion encore floue** : aucune signalée
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune signalée
- **Part du travail assistée par l'IA** (estimation en %) : 50 %
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. Docker Desktop est installé sur Windows 11 : `docker --version` donne 29.1.3.
  2. `docker run hello-world` échoue : `failed to connect to the docker API at npipe:////./pipe/dockerDesktopLinuxEngine; check if the path is correct and if the daemon is running`.
  3. Cause : Docker Desktop n'était pas lancé. À relancer avant la séance 6.
- **Question à poser en début de séance 6** : aucune pour l'instant

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☑ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☑ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☑ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☑ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☑ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
