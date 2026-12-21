# Conception de la séance 1

Trois pages statiques et un accueil, avec des données écrites en dur. Ce HTML sera repris en PHP à la séance 2.

| # | Décision | Raison | Alternatives écartées |
|---|---|---|---|
| 1 | Liens avec paramètre : `detail.html?ref=VP-001` et `formulaire.html?ref=VP-001` | L'URL dit déjà quel équipement est visé ; PHP lira `ref` à la séance 2 | Lien sans paramètre (tout à reprendre ensuite) ; une page par équipement (HTML dupliqué) |
| 2 | Formulaire : tous les équipements, les indisponibles grisés | On voit que le matériel existe sans pouvoir le choisir | Disponibles seulement ; tous sélectionnables |
| 3 | `index.html` : accueil court avec deux boutons | Vraie page d'entrée, future route `/` | Redirection vers la liste |
| 4 | Menu déplié à partir de 768 px (`navbar-expand-md`) | Même seuil que les deux dates du formulaire | `sm` (un second seuil à retenir) ; `lg` (menu replié sur tablette, inutile pour deux liens) |
| 5 | Tableau sur mobile : défilement horizontal (`table-responsive`) | Une seule classe, aucune donnée masquée | Masquer une colonne ; cartes sur mobile |
| 6 | Défi B, charte ITU | Fait travailler les variables et la priorité CSS, et servira toute l'année | Thème sombre ; Tailwind ; audit d'accessibilité |
| 6a | Couleurs du TP : bleu `#222E76`, vert `#76B729` | Consigne du TP ; ce vert est aussi celui du logo | Couleurs du site de l'ITU (`#283A97`, `#B2D235`) |
| 6b | Polices de la charte, Fractul et Aktiv Grotesk, dans le dépôt | Rendu fidèle ; usage éducatif, avec l'accord de l'enseignant | Outfit et Plus Jakarta Sans par Google Fonts ; polices sur un seul poste |

## Limites connues

- Le paramètre `ref` n'a pas encore d'effet : la page détail montre toujours `VP-001` et le formulaire ne présélectionne rien.
- Griser une option est un contrôle côté navigateur, facile à contourner. Le serveur devra revérifier la disponibilité à la séance 2.
- Rien ne vérifie que le retour prévu suit la date de sortie.
- L'en-tête et le pied de page sont recopiés dans chaque page, jusqu'au gabarit commun de la séance 3.
- Le vert ne porte jamais de texte blanc : son contraste est de 2,4 pour 4,5 recommandé.
