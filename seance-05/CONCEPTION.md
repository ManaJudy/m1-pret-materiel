# Conception de la séance 5

Flight remplace le routeur et la lecture de la requête écrits à la séance 4, et Composer remplace le chargeur de classes. Les adresses, les modèles et les tests ne changent pas.

| # | Décision | Raison | Alternatives écartées |
|---|---|---|---|
| 1 | Les champs sont lus par une fonction d'aide, `texte(Flight::request()->query, 'q')` | Flight donne les données brutes : avec `/equipements?q[]=x`, la ligne du TP provoque une erreur 500. Le contrôle est écrit une seule fois | Répéter `trim((string) (... ?? ''))` à chaque lecture |
| 2 | `flight.allow_method_override` à `false` et `flight.case_sensitive` à `true` | Par défaut, `GET /prets/3/retour?_method=POST` exécute le retour : un simple lien modifie la base. Et `/EQUIPEMENTS` répond 200 | Garder les réglages de Flight ; désactiver seulement `_method` |
| 3 | Page 405 avec `Flight::map('methodNotFound', ...)` | Même mise en page que la 404 | Garder la réponse de Flight, une phrase en anglais sans mise en page |
| 4 | Défi C, page d'erreur générale | Par défaut, Flight affiche « 500 Internal Server Error » et n'écrit la cause nulle part. Utile pour les séances 6 et 7, où la connexion à la base peut échouer | API JSON (personne ne l'utilise encore) ; groupe de routes et journal d'accès (le serveur affiche déjà les requêtes) ; conteneur d'injection (peu utile avec des modèles `static`) |

## Détails retenus

- `Database` reste dans `app/Core/` : le TP demande de ne pas changer les modèles, qui l'utilisent.
- Les réglages de Flight sont dans `public/index.php`, les pages 404, 405 et 500 à la fin de `config/routes.php`.
- `data/erreurs.log` n'est ni versionné ni accessible depuis le navigateur. Si `data/` n'existe pas, le détail s'affiche dans le terminal.
- Si la mise en page elle-même est en panne, la page 500 se réduit à une phrase.

## Ce que Flight change par rapport à la séance 4

- Une redirection répond 303 (« See Other ») au lieu de 302.
- `HEAD` et `OPTIONS` sont acceptés sur toutes les routes `GET` ; la séance 4 répondait 405.
- L'en-tête `Allow` vient d'une seule route : `PUT /prets/nouveau` annonce `POST, OPTIONS`, sans `GET`, alors que l'adresse accepte les deux.
- `//equipements` répond 404 au lieu d'afficher l'accueil.

## Limites connues

- Les contrôleurs appellent directement `Flight`, et le projet dépend maintenant de cette bibliothèque.
- Une erreur survenue avant `Flight::start()`, par exemple dans `config/`, n'est pas attrapée par la page 500.
- `data/erreurs.log` grossit sans limite.
- Toujours aucune protection CSRF, et le message de confirmation revient si on actualise la page.
