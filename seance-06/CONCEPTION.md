# Conception de la séance 6

L'application tourne dans un conteneur avec Apache et PHP 8.3, et sa base est dans un volume. Côté PHP, seul `config/config.php` change.

| # | Décision | Raison | Alternatives écartées |
|---|---|---|---|
| 1 | Défi B, contrôle de santé : `curl` teste `/` toutes les 15 secondes | Le même mécanisme permettra d'attendre que PostgreSQL soit prêt (séance 7) | Deux étapes (image plus légère, mais sans effet sur la suite) ; sans privilège (`entrypoint.sh`, à ne pas modifier, utilise `runuser`, réservé à l'administrateur) ; mode développement (`docker compose up` chargerait ce fichier automatiquement, et le code monté masquerait `vendor/`) |
| 2 | `date_default_timezone_set('Indian/Antananarivo')` dans `config/config.php` | Le conteneur est en UTC : entre minuit et 3 h, un retour était daté de la veille. C'est une règle de l'application, valable avec et sans Docker | Réglage PHP dans l'image (sans Docker, on dépend du `php.ini` de la machine) ; variable d'environnement (ce fuseau n'a pas de raison de changer) |
| 3 | Variable `JOURNAL_ERREURS` : `php://stderr` dans Compose, `data/erreurs.log` par défaut | Les erreurs se lisent avec `docker compose logs web`, et le volume ne contient que la base | Garder le fichier (il faut entrer dans le conteneur pour le lire) ; toujours le journal de PHP |
| 4 | `php.ini-production` activé dans l'image | Sans `php.ini`, PHP affiche ses erreurs dans la page | Suivre le modèle du TP à la lettre |
| 5 | Port publié sur `127.0.0.1` seulement | L'application n'a pas de connexion et montre des noms et des e-mails | `8080:80`, ouvert sur toutes les interfaces de la machine |

## Détails retenus

- `DB_FILE` est un chemin absolu : avec un chemin relatif, `entrypoint.sh` partirait de la racine du projet et Apache de `public/`.
- Le volume est monté sur `data/`, que le `Dockerfile` donne à `www-data` : un volume neuf reprend ce propriétaire, donc PHP peut écrire.
- `.gitattributes` garde `entrypoint.sh` en fins de ligne Linux ; avec des fins de ligne Windows, le conteneur ne démarre pas.
- `.dockerignore` exclut aussi `data/erreurs.log`.

## Limites connues

- La page `/` ne lit pas la base : si la base est en panne, le contrôle de santé reste « healthy ».
- Docker signale un conteneur « unhealthy », mais ne le redémarre pas.
- `entrypoint.sh` vérifie seulement que le fichier de la base existe, pas qu'il est complet.
- Une adresse inconnue en `.php` (`/liste.php`) reçoit la page 404 d'Apache, pas celle de l'application.
- L'image pèse 775 Mo, surtout à cause des outils de compilation de l'image officielle de PHP.
- Les heures des journaux d'Apache restent en UTC.
- Toute modification du code demande de reconstruire l'image.
- Toujours aucune protection CSRF.
