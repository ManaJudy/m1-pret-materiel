# Conception de la séance 3

Toutes les requêtes passent par `public/index.php`. Il lit la méthode et le chemin, puis appelle une action, qui prépare les données d'un gabarit.

| # | Décision | Raison | Alternatives écartées |
|---|---|---|---|
| 1 | Défi A, routes à paramètres nommés : `/equipements/{id}` | Au cœur du routage, routes lisibles, et proche de l'écriture de Flight (séance 5) | Message en session (surtout visuel) ; journal d'accès ; redirections 301 (le serveur intégré répond lui-même 404 à `/liste.php`, sans exécuter `index.php`) |
| 2 | Confirmation gardée dans l'adresse (`?ok=1`, `?ok=retour`) | Aucune session à gérer. L'action lit le paramètre, le gabarit ne reçoit que le message | Message en session ; aucun message |
| 3 | Petites fonctions dans `actions.php` : `valider_pret()`, `equipements_disponibles()`, `afficher_formulaire()` | L'affichage et le traitement du formulaire partagent le même code, et la validation se lit seule | Tout dans les actions (répétitions) ; `src/prets.php` (anticipe les modèles de la séance 4) |
| 4 | Retour d'un prêt déjà rendu : redirection vers la fiche, rien n'est modifié | Un double clic reste sans conséquence | Erreur 409 |
| 5 | `/index.php` répond 404 | Aucune route ne correspond : pas de code en plus, et une seule adresse par page | Redirection 301 vers `/` |

## Choix des séances précédentes modifiés

- Les adresses `.php` disparaissent : `detail.php?id=1` devient `/equipements/1`, `formulaire.php?equipement=1` devient `/prets/nouveau?equipement=1`.
- `init.php` et la base sont hors du dossier servi : le navigateur ne peut plus les atteindre. Cela corrige deux limites de la séance 2.

## Limites connues

- Les actions sont des fonctions globales, et le SQL est écrit au milieu de leur logique.
- Un paramètre de route est toujours un nombre entier : `{id}` ne peut pas capturer un texte.
- Le nom entre accolades doit être celui du paramètre de l'action (`{id}` et `$id`), sinon PHP lance une erreur.
- Une adresse inconnue qui contient un point (`/liste.php`) reçoit la page 404 du serveur intégré, pas celle de l'application.
- Le message de confirmation revient si on actualise la page, et il n'y a toujours aucune protection CSRF.
