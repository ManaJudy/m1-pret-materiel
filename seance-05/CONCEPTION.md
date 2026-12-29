# Conception de la séance 5

Flight remplace le routeur et la lecture de la requête écrits à la séance 4, et Composer remplace le chargeur de classes. Les adresses, les modèles et les tests ne changent pas.

| # | Décision | Raison | Alternatives écartées |
|---|---|---|---|
| 1 | Les champs sont lus par une fonction d'aide, `texte(Flight::request()->query, 'q')` | Flight donne les données brutes : avec `/equipements?q[]=x`, la ligne du TP provoque une erreur 500. Le contrôle est écrit une seule fois | Répéter `trim((string) (... ?? ''))` à chaque lecture |
| 2 | `flight.allow_method_override` à `false` et `flight.case_sensitive` à `true` | Par défaut, `GET /prets/3/retour?_method=POST` exécute le retour : un simple lien modifie la base. Et `/EQUIPEMENTS` répond 200 | Garder les réglages de Flight ; désactiver seulement `_method` |
| 3 | Page 405 avec `Flight::map('methodNotFound', ...)` | Même mise en page que la 404 | Garder la réponse de Flight, une phrase en anglais sans mise en page |
| 4 | Défi C, page d'erreur générale | Par défaut, Flight affiche « 500 Internal Server Error » et n'écrit la cause nulle part. Utile pour les séances 6 et 7, où la connexion à la base peut échouer | API JSON (personne ne l'utilise encore) ; groupe de routes et journal d'accès (le serveur affiche déjà les requêtes) ; conteneur d'injection (peu utile avec des modèles `static`) |
