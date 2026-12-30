# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU003274 |
| **Nom et prénom** | JEAN FRANCOIS Manakasina Judicaël |
| **Date** | 31/12/2026 |
| **Durée réelle** | 1 h 20 |
| **Dépôt public** | https://github.com/ManaJudy/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | `ef7e91b` (dernier commit de code) |
| **Système et version de Docker** | Windows 11, Docker 29.1.3 (Docker Desktop, WSL 2), Compose 2.40.3 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☑ |
| Lire un `Dockerfile` | ☐ | ☑ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☑ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☑ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☑ | ☐ |

- `docker --version` : `Docker version 29.1.3, build f52814d`
- `docker run hello-world` : `Hello from Docker! This message shows that your installation appears to be working correctly.` Docker Desktop n'était pas lancé au début de la séance (section 6).

---

## 2. Journal des étapes

| Heure du commit | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 02:25 | 1 | Premiers conteneurs, `composer install` et tests des modèles dans un conteneur | Docker Desktop n'était pas lancé | Le démarrer |
| 02:26 | 2 | `Dockerfile`, `.dockerignore`, `docker/apache.conf`, `docker/entrypoint.sh` | Git convertit les fins de ligne au format Windows, ce qui empêche `entrypoint.sh` de démarrer | `.gitattributes` avec `*.sh text eol=lf` |
| 02:26 | 3 | `docker-compose.yml`, `DB_FILE` et `JOURNAL_ERREURS` lus avec `getenv()` | Le conteneur est en UTC : à 2 h du matin, il était encore à la veille | `date_default_timezone_set('Indian/Antananarivo')` |
| — | 4 | Expérience A : avec volume, avec `down -v`, sans volume (section 4) | Aucune | — |
| — | 5 | Expérience B : durée des constructions, couches, taille de l'image (section 4) | Aucune | — |
| 02:29 | 6 | Défi B : contrôle de santé | Il reste « healthy » quand la base est absente | Limite notée (section 7) |

### Sorties de la partie 1

| Commande | Sortie | Interprétation |
|---|---|---|
| `docker run --rm hello-world` | `Hello from Docker!` | Docker télécharge l'image, crée un conteneur, affiche sa sortie, puis le supprime |
| `docker run --rm php:8.3-cli php -v` | `PHP 8.3.38 (cli)` | C'est le PHP du conteneur : ma machine a PHP 8.2.12 |
| `docker run --rm php:8.3-cli php -m` | Liste d'extensions, dont `PDO` et `pdo_sqlite` | L'image contient déjà ce qu'il faut pour SQLite |
| `docker images` | `hello-world` et `php:8.3-cli` (750 Mo) | Les images restent sur la machine après la fin du conteneur |
| `docker ps -a` | Aucun conteneur `hello-world` ni `php:8.3-cli` | `--rm` les a supprimés |
| `php tests/modeles.php` dans `php:8.3-cli` | 26 vérifications réussies sur 26 | Le code fonctionne aussi avec PHP 8.3 |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> `--rm` supprime automatiquement le conteneur dès que la commande est terminée ; l'image, elle, reste. `-v` rend le dossier courant de ma machine accessible dans le conteneur, sous `/app`, et cela marche dans les deux sens : `vendor/`, créé dans le conteneur, apparaît sur ma machine. Le conteneur apporte son propre PHP 8.3 et n'utilise pas celui de la machine. Il faut seulement que mon code soit compatible avec les deux versions.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Pour ne pas réinstaller les dépendances à chaque changement de code : leur couche ne dépend que de ces deux fichiers. À la deuxième construction, Docker réutilise son cache et finit en 1,6 seconde. Apache sert `public/` pour que les visiteurs n'aient pas accès au code, à la configuration ni à la base : `/config/config.php` et `/data/pret.sqlite` répondent 404.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Pour changer les réglages selon la machine sans toucher au code. Cela évite aussi d'écrire des mots de passe dans le dépôt. `docker compose down` supprime le conteneur mais garde les données ; `docker compose down -v` supprime aussi le volume, donc les données.

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Dans `/var/lib/docker/volumes/seance-06_donnees/_data`. Ce dossier est dans la machine Linux de Docker (WSL 2), pas directement dans Windows. La base SQLite mérite un volume, car on ne peut pas recréer les prêts enregistrés. Le code et `vendor/` n'en ont pas besoin, ils sont déjà dans l'image.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Docker réinstallerait toutes les dépendances à chaque fois, donc ce serait plus lent. Ici l'écart serait de quelques secondes, car il n'y a que Flight, mais il grandit avec le nombre de bibliothèques.

### Fichiers fournis, ligne par ligne

**`docker/apache.conf`**

| Ligne | Rôle |
|---|---|
| `<Directory /var/www/html/public>` ... `</Directory>` | Les règles valent pour ce dossier et ce qu'il contient |
| `AllowOverride None` | Les fichiers `.htaccess` sont ignorés |
| `Require all granted` | Tout le monde peut accéder au dossier |
| `FallbackResource /index.php` | Si l'adresse ne correspond à aucun fichier, `index.php` répond : c'est le point d'entrée unique |

**`docker/entrypoint.sh`**

| Ligne | Rôle |
|---|---|
| `#!/bin/sh` | Le script est exécuté par `/bin/sh` |
| `set -e` | Le script s'arrête à la première erreur |
| `cd /var/www/html` | Se place à la racine du projet |
| `if [ ! -f "${DB_FILE:-data/pret.sqlite}" ]; then` | Si le fichier de la base n'existe pas ; sans `DB_FILE`, on cherche `data/pret.sqlite` |
| `echo "Première exécution : création de la base"` | Message visible dans `docker compose logs web` |
| `runuser -u www-data -- php init.php` | Crée la base avec l'utilisateur d'Apache, pour que l'application puisse y écrire |
| `fi` | Fin de la condition |
| `exec "$@"` | Remplace le script par la commande de `CMD`, donc Apache, qui reçoit alors directement le signal d'arrêt |

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | 200 sur `/`, `/equipements` et `/equipements/2` ; testé aussi depuis un clone neuf du dépôt | Oui |
| Logs du premier démarrage : création de la base | `Première exécution : création de la base`, puis `Base créée : 4 équipements` | Oui |
| Logs d'un second démarrage : pas de recréation | Aucun de ces deux messages | Oui |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | Oui, le prêt de Naina est toujours là | Oui |
| `docker compose down -v` puis `docker compose up` : état de la base | Base recréée avec les données de départ, le prêt de Naina a disparu | Oui |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | 200 sur les pages, 404 sur `/equipements/999` | Oui |
| `php tests/modeles.php` sur la machine hôte | 26 vérifications réussies sur 26 | Oui |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :
  - avec volume : le prêt est conservé, la base n'est pas recréée ;
  - avec `down -v` : le volume est supprimé, l'entrée affiche `Première exécution : création de la base` et le prêt a disparu ;
  - sans volume : le prêt disparaît dès le premier `docker compose down`, car la base était dans le conteneur supprimé.
- **Expérience B : durée de la 2e construction sans modification** : 1,6 s, contre environ 44 s pour la toute première (téléchargements compris)
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :
  - vue : `COPY . .` et les trois étapes suivantes (`dump-autoload`, copie de `entrypoint.sh`, `chmod`), en 2,7 s. `composer install` reste en cache ;
  - `composer.json` : la copie de `composer.json` et `composer.lock`, `composer install` et tout ce qui suit, en 7 s.
- **Expérience B : taille de l'image et couche la plus lourde** : 775 Mo. La plus lourde (365 Mo) vient de l'image officielle de PHP : ce sont ses outils de compilation. Parmi mes couches, c'est l'installation de Git et d'Unzip (38 Mo).

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

Le code a été écrit avec un assistant IA à partir de mes choix de conception. Il m'a présenté des options pour chaque point, avec une recommandation, et j'ai tranché ; les décisions et leurs raisons sont dans `seance-06/CONCEPTION.md`. J'ai suivi ses cinq recommandations.

Je n'ai pas posé de question technique pendant cette séance.

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `failed to connect to the docker API at npipe:////./pipe/dockerDesktopLinuxEngine; check if the path is correct and if the daemon is running` | Docker Desktop n'était pas lancé | Le démarrer | Le lancer avant la séance |
| `exec /usr/local/bin/entrypoint.sh: no such file or directory`, provoquée pour vérifier le risque | Avec des fins de ligne Windows, Linux cherche `/bin/sh` suivi d'un caractère invisible | `*.sh text eol=lf` dans `seance-06/.gitattributes` | Fixer les fins de ligne des scripts Linux dans le dépôt |
| Aucun message : la date du conteneur était le 30/12 alors qu'il était 2 h du matin le 31/12 | Le conteneur est en UTC, 3 heures derrière Madagascar | `date_default_timezone_set('Indian/Antananarivo')` (`config/config.php`, ligne 3) | Fixer le fuseau dans l'application |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, contrôle de santé
- **Démarche suivie** : dans `docker-compose.yml`, `curl` teste `http://localhost/` toutes les 15 secondes depuis le conteneur. `--fail` transforme une réponse 400 ou plus en échec, et trois échecs de suite rendent le conteneur « unhealthy ». J'ai choisi ce défi parce que le même mécanisme permettra d'attendre que PostgreSQL soit prêt à la séance 7.
- **Résultat** (captures dans `journal/seance-06/captures/`) : `docker compose ps` affiche `Up 7 seconds (healthy)`. Quand la page d'accueil est en panne, l'état passe à `unhealthy` en 41 secondes, puis revient à `healthy` après la réparation. Les captures montrent l'application dans le conteneur : `docker-accueil-1280.png`, `docker-liste-1280.png` et `docker-pret-conserve-1280.png` (le prêt après `down` puis `up`).
- **Limites constatées** : la page `/` ne lit pas la base, donc l'état reste « healthy » même si la base est absente et que `/equipements` répond 500. Docker signale le problème, mais ne redémarre pas le conteneur.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

Réponses données pendant un quiz, corrigées et complétées avec l'assistant.

**1. Différence entre une image et un conteneur**

> L'image est le modèle, en lecture seule. Le conteneur est ce modèle en marche. On peut lancer plusieurs conteneurs à partir de la même image.

**2. Rôle d'un volume et exemple de donnée à y placer**

> Il garde les données quand le conteneur est supprimé. Exemple : la base SQLite.

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> Quand une couche change, toutes les suivantes sont refaites. On met donc les dépendances avant le code, pour ne pas les réinstaller à chaque changement de code.

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Pour changer les réglages selon la machine sans toucher au code.

**5. À quoi sert un fichier `.dockerignore` ?**

> À ne pas copier les fichiers inutiles ou privés dans l'image, comme `.git` ou la base locale.

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> Avantage : l'application marche pareil sur toutes les machines. Limite : c'est lourd, l'image fait 775 Mo.

---

## 9. Bilan

- **Une notion maintenant claire** : lire un `Dockerfile` et comprendre l'ordre de ses instructions (niveau 2 au départ, 3 à la fin)
- **Une notion encore floue** : aucune signalée
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune signalée
- **Part du travail assistée par l'IA** (estimation en %) : 50 %
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)**, relevées avec l'assistant à partir de l'énoncé et des choix de la séance :
  1. SQLite est un simple fichier ; le serveur est un programme séparé, donc un deuxième conteneur.
  2. Il faut se connecter au serveur avec une adresse, un utilisateur et un mot de passe, à fournir par variables d'environnement.
  3. Le serveur met du temps à démarrer : l'application doit attendre qu'il soit prêt.
- **Question à poser en début de séance 7** : aucune pour l'instant

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☑ |
| Lire un `Dockerfile` | ☐ | ☐ | ☑ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☑ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☑ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☐ | ☑ |

---

## 10. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-06/` du dépôt public
- [x] Captures dans `journal/seance-06/captures/`
- [x] Sources placées dans `seance-06/`, commits poussés
- [x] Tag `seance-06` créé et poussé
