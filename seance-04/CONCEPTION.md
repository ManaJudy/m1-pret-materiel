# Conception de la séance 4

L'application garde ses adresses et ses codes HTTP. `actions.php` est réparti entre des modèles (données et règles), des contrôleurs (coordination) et des vues (HTML).

| # | Décision | Raison | Alternatives écartées |
|---|---|---|---|
| 1 | Chaque modèle modifie seulement sa table : `Pret` ouvre la transaction, puis appelle `Equipement::reserver()` ou `Equipement::liberer()` | Un seul responsable par table ; à la séance 7, on saura où chercher chaque requête | `Pret` écrit aussi dans `equipements` (tout au même endroit, mais deux responsables pour une table) |
| 2 | Un échec prévisible se signale par `false` | Une seule cause possible, facile à tester, et cohérent avec `trouver()` | Exception métier (une classe et des `try/catch` en plus) ; liste d'erreurs (un tableau vide pour dire « réussi » est peu naturel) |
| 3 | Défi B, prêts en retard : `Pret::enRetard()` et `/prets/retards` | Traverse la route, le contrôleur, le modèle et la vue, et sert à l'utilisateur | Classe `Validateur` (un seul formulaire) ; réponse JSON (personne ne l'utilise encore) ; interface de dépôt (s'accorde mal avec les méthodes `static` du TP) |

## Détails retenus

- Durée d'un prêt : `Pret::DUREE_MAX`, 14 jours. Du 1er au 15 est accepté, du 1er au 16 est refusé.
- Un prêt est en retard à partir du lendemain de la date de retour prévue.
- `Pret::trouver()` s'ajoute aux méthodes du TP : il sert à la page 404 et à la redirection après un retour.
- `layout.php` reçoit `$chemin_courant` au lieu d'appeler une fonction, car le chemin est maintenant lu par `Request`.

## Limites connues

- Les modèles appellent directement `Database` : on ne peut pas les tester sans une vraie base SQLite.
- `valider()` attend un tableau contenant tous les champs du formulaire.
- Un équipement en panne ne peut pas être signalé depuis l'application, et un retour le remettrait à « Disponible ».
- La règle des 14 jours ne vaut que pour les nouveaux prêts : celui de Hery, dans `schema.sql`, dure 19 jours.
- `decompte()`, demandé par le TP, n'est encore affiché sur aucune page.
- Le message de confirmation revient si on actualise la page, et il n'y a toujours aucune protection CSRF.
