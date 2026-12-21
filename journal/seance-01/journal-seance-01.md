# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003274 |
| **Nom et prénom** | JEAN FRANCOIS Manakasina Judicaël |
| **Date** | 21/12/2026 |
| **Durée réelle** | Environ 1 h |
| **Dépôt public** | https://github.com/ManaJudy/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | `a965b7e` (dernier commit de code) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☑ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☑ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☑ | ☐ |
| Tests responsive | ☐ | ☑ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure du commit | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 21:24 | 1 | Page liste avec quatre équipements et les trois états | Aucune | — |
| 21:24 | 2 | Formulaire de prêt, test des champs vides, de l'e-mail incorrect et du focus | Que faire des équipements indisponibles ? | Je les affiche tous, les indisponibles sont grisés |
| 21:27 | 3 | Habillage Bootstrap des pages et page d'accueil | Quel seuil choisir pour replier le menu ? | `navbar-expand-md`, le même seuil que les deux dates |
| 21:27 | 4 | Tests à 360, 768 et 1280 px, captures | À 360 px, la page liste mesurait 389 px de large | Tableau placé dans `table-responsive` |
| 21:27 | 5 | Page détail, liens « Voir » et « Emprunter » | Une page statique montre toujours le même équipement | Lien avec `?ref=VP-001`, qui servira en séance 2 |
| 21:29 | 6 | Défi B : couleurs, polices et logo de l'ITU | Menu sur deux lignes à 360 px, lien inactif trop pâle | Logo réduit à 20 px, sélecteur plus précis |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> `meta viewport` demande au mobile d'utiliser la vraie largeur de l'écran. Sans elle, la page s'affiche comme sur un écran d'environ 980 px, puis elle est réduite : le texte est minuscule et le menu ne se replie pas. `thead` contient les titres des colonnes et `tbody` les données. La structure est plus claire, et en séance 2 une boucle PHP remplira seulement le `tbody`.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> `id` identifie un élément unique dans la page : il sert au `label`, au CSS et au JavaScript. `name` est la clé envoyée au serveur avec la valeur du champ. C'est `name` qui servira à PHP, par exemple `$_POST['emprunteur']`.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Le menu est replié sous 768 px et déplié à partir de 768 px. C'est la classe `navbar-expand-md` qui commande ce seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

Le code des pages a été écrit par un assistant IA à partir de mes choix de conception. Il m'a présenté des options pour chaque point et j'ai tranché ; les décisions et leurs raisons sont dans `seance-01/CONCEPTION.md`.

### Échange n° 1

- **Partie / niveau** : partie 6, niveau 3 (défi B)
- **Essai seul avant le prompt** (durée, résultat) : aucun
- **Prompt envoyé** : « Pour la charte graphique de l'ITU, va dans le projet du site : il y a tout, même la police Fractul et la charte dans le CSS. »
- **Réponse retenue** (résumé) : les couleurs du site (`#283A97`, `#B2D235`) ne sont pas celles du TP (`#222E76`, `#76B729`). J'ai gardé celles du TP.
- **Réponse rejetée ou modifiée**, avec la raison : l'assistant conseillait des polices gratuites proches, à cause de la licence. J'ai gardé les polices de la charte, avec l'accord de l'enseignant pour un usage éducatif.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : couleurs comparées à celles du logo, contrastes calculés, polices chargées dans Chrome, validateur sans erreur
- **Apprentissage** (une phrase, avec vos mots) : changer `--bs-primary` ne suffit pas, car les boutons Bootstrap ont leurs propres variables.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Page plus large que l'écran à 360 px (389 px) | Le tableau ne peut pas rétrécir davantage | `table-responsive` autour du tableau | Tester à 360 px dès qu'il y a un tableau |
| Menu sur deux lignes à 360 px | Logo trop large à côté du titre | Hauteur du logo réduite de 24 à 20 px | Retester le mobile après chaque ajout dans le menu |
| Lien inactif trop pâle malgré ma règle CSS | `.navbar` est moins spécifique que `.navbar[data-bs-theme="dark"]` de Bootstrap | Même sélecteur que Bootstrap dans `style.css` | Regarder dans F12 quelle règle est barrée |
| Le site validator.w3.org répond 503 | Service indisponible | Même validateur (Nu Html Checker) lancé en local | Prévoir la version locale |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, charte ITU
- **Démarche suivie** : redéfinir les variables CSS de Bootstrap dans `style.css`, chargé après lui : variables générales, boutons, liens et menu. Ajouter ensuite les polices et le logo.
- **Résultat** (captures dans `journal/seance-01/captures/`) : `liste-1280-avant-charte.png` et `liste-1280.png`
- **Limites constatées** : le vert avec du texte blanc est peu lisible (contraste de 2,4 pour 4,5 recommandé), il reste donc un accent. La couleur du focus des champs est écrite en dur dans Bootstrap : il a fallu une règle à part.

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

Réponses corrigées et raccourcies avec l'assistant après un quiz. Pour la question 6, j'avais oublié le coût.

**1. Quatre balises sémantiques de structure et leur rôle**

> `<header>` : l'en-tête, avec le logo et le menu. `<nav>` : les liens de navigation. `<main>` : le contenu principal, unique dans la page. `<footer>` : le pied de page.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Le navigateur sait quel texte décrit quel champ. Un clic sur le `label` place le curseur dans le champ, et un lecteur d'écran annonce son nom. Le `for` doit être égal à l'`id`.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px, le bloc prend toute la largeur. À 900 px, il en prend la moitié (6 colonnes sur 12). Le changement se fait à 768 px.

**4. Différence entre `container` et `container-fluid`**

> `container` centre le contenu et limite sa largeur (1320 px au maximum). `container-fluid` prend toujours toute la largeur.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Le sélecteur le plus spécifique gagne. À égalité, c'est la dernière règle lue, donc `style.css`, chargé après Bootstrap. `!important` passe devant.

**6. Intérêt et coût d'un framework CSS**

> Intérêt : aller vite, avec une grille, des boutons, des formulaires et un menu mobile déjà prêts. Coût : du poids (environ 233 Ko de CSS avant compression), beaucoup de classes dans le HTML et des règles à comprendre pour personnaliser.

---

## 7. Bilan

- **Une notion maintenant claire** : la priorité CSS, d'abord la spécificité, puis l'ordre de lecture
- **Une notion encore floue** : quelles variables Bootstrap redéfinir pour chaque composant
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune
- **Part du travail assistée par l'IA** (estimation en %) : 50 %
- **Question à poser en début de séance 2** : comment garder les valeurs déjà saisies quand PHP refuse le formulaire ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☑ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☑ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☑ |
| Grille Bootstrap | ☐ | ☐ | ☑ | ☐ |
| Tests responsive | ☐ | ☐ | ☑ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
