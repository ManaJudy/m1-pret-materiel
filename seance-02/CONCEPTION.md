# Conception de la séance 2

Les pages de la séance 1 deviennent dynamiques : une base SQLite, lue et modifiée avec PDO, et un fichier PHP par page.

| # | Décision | Raison | Alternatives écartées |
|---|---|---|---|
| 1 | PHP en haut de chaque page, HTML en dessous | Simple, et une page se lit de haut en bas ; la redirection part avant tout affichage | Fonctions dans `inc/` (anticipe les modèles de la séance 4) ; SQL au milieu du HTML |
| 2 | Disponibilité : vérifiée à la validation, puis par un `UPDATE ... WHERE id = ? AND etat = 'Disponible'` dans la transaction | Si deux personnes valident presque en même temps, un seul prêt passe | Un `SELECT` seul : l'état peut changer avant l'écriture |
| 3 | Confirmation par un paramètre dans l'URL (`&ok=1`) | Une ligne, aucune session à gérer | Message en session ; session avec jeton CSRF |
| 4 | Fichiers accessibles par le navigateur : rien de plus que le TP | L'application ne tourne qu'en local ; le point d'entrée change à la séance 3 | `init.php` réservé au terminal ; base hors du dossier servi |
| 5 | Défi A, retour de prêt | Complète le cycle : sans lui, un équipement prêté le reste. Même logique que la décision 2 | Recherche complète ; tri et pagination ; tableau de bord |

## Choix de la séance 1 modifiés par le TP

- Les liens utilisent l'identifiant (`detail.php?id=1`, `formulaire.php?equipement=1`) et non plus la référence.
- La liste déroulante ne propose que les équipements disponibles ; les autres n'y sont plus grisés.
- « Salle B12 · acheté en 2023 » disparaît : le schéma n'a pas de colonne pour ces informations.

## Limites connues

- Ouvrir `/init.php` dans le navigateur efface les prêts et recrée la base.
- `/data/pret.sqlite` peut être téléchargé, avec les noms et les e-mails.
- Aucune protection CSRF : un autre site pourrait faire envoyer le formulaire.
- Le message de confirmation revient si on actualise la page, mais rien n'est enregistré deux fois.
- L'état d'un équipement et ses prêts en cours disent la même chose à deux endroits : ils doivent toujours être modifiés ensemble.
- Les mêmes requêtes SQL sont écrites dans plusieurs pages.
- La recherche ignore la casse, sauf pour les lettres accentuées (« CAMÉRA » ne trouve pas « Caméra ») : c'est le comportement de `LIKE` dans SQLite.
- Un prêt daté dans le futur peut être rendu aujourd'hui, donc avant sa date de sortie.
