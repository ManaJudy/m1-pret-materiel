# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003274 |
| **Nom et prénom** | JEAN FRANCOIS Manakasina Judicaël |
| **Date** | 22/12/2026 |
| **Durée réelle** | Environ 1 h 30 |
| **Dépôt public** | https://github.com/ManaJudy/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | `c2b11df` (dernier commit de code) |
| **Système et version de PHP** | Windows 11, PHP 8.2.12 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☑ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☑ | ☐ |
| Requêtes préparées | ☐ | ☑ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☑ |
| Échappement et failles XSS | ☑ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure du commit | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 22:50 | 1 | Schéma SQL, connexion PDO, script `init.php` | Aucune | — |
| 22:50 | 2 | Tableau rempli par la base, pastilles de couleur, message si la liste est vide | Aucune | — |
| 22:51 | 3 | Formulaire validé côté serveur, prêt enregistré dans une transaction | Deux personnes peuvent valider le même équipement presque en même temps | `UPDATE` avec `AND etat = 'Disponible'`, puis contrôle du nombre de lignes modifiées |
| 22:51 | 4 | Page détail avec historique, erreur 404, redirection vers cette page | Comment confirmer le prêt après la redirection ? | Paramètre `&ok=1` dans l'adresse, sans session |
| 22:52 | 5 | En-tête et pied de page dans `inc/` | Le titre et le lien actif changent selon la page | Variables `$titre` et `$pageActive`, définies avant `header.php` |
| 22:53 | 6 | Recherche par désignation, injection SQL et XSS reproduites puis corrigées | « Caméra » ne donnait aucun résultat depuis le terminal | Le terminal n'envoyait pas le « é » en UTF-8 ; la page était correcte |
| 22:53 | 7 | Défi A : retour de prêt | Un double clic pourrait enregistrer deux retours | L'`UPDATE` ne modifie qu'un prêt encore en cours |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Au second lancement, la base est remise à zéro. `schema.sql` commence par `DROP TABLE IF EXISTS` : les tables sont supprimées, recréées, puis remplies avec les données de départ. Il n'y a ni erreur ni doublon, mais les prêts ajoutés entre-temps sont perdus. Avec `ERRMODE_EXCEPTION`, une requête qui échoue lance une exception au lieu d'échouer en silence. Le fichier `.sqlite` n'est pas versionné, car `init.php` le recrée à partir de `schema.sql`. Il contient aussi des noms et des e-mails, et le dépôt est public.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Le résultat est le même : `<?=` est le raccourci de `<?php echo`. `(int)` garantit qu'on affiche un nombre entier, donc sans guillemet ni balise : il est sans danger dans le lien.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Après la redirection, on est sur `detail.php` : F5 recharge seulement cette page. Sans la redirection, le navigateur proposerait de renvoyer le formulaire, et l'application répondrait « Choisissez un équipement disponible », car il est déjà prêté. Il n'y aurait pas de doublon, mais un message déroutant.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> 41 lignes étaient identiques dans les quatre pages. Si le fichier est introuvable, `include` affiche un avertissement et continue, alors que `require` arrête tout avec une erreur fatale. Le partage de variables est fragile, car rien n'oblige à définir `$titre` et `$pageActive` avant l'en-tête. Si on en oublie une, PHP affiche un avertissement, et le titre est vide ou le menu n'est plus surligné.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Non, elle ne suffit pas. Elle bloque l'injection SQL, mais un `<script>` est enregistré comme du simple texte. Sans `e()` à l'affichage, il s'exécute chez tous ceux qui ouvrent la page : c'est une faille XSS stockée. Les deux protections ne sont pas interchangeables, elles se complètent : la requête préparée agit quand on envoie les données à la base, l'échappement quand on les affiche.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Cinq erreurs affichées, une par champ obligatoire. Il faut contourner `required` pour atteindre le serveur. | Oui |
| E-mail invalide | « L'adresse e-mail n'est pas valide. », saisie conservée | Oui |
| Retour antérieur à la sortie | « Le retour prévu ne peut pas être antérieur à la sortie. », saisie conservée | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Prêt ajouté, équipement passé à « Prêté », redirection vers sa page | Oui |
| Actualisation (F5) après enregistrement | La page détail se recharge, toujours un seul prêt en base | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | « Choisissez un équipement disponible. », rien n'est enregistré | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : `Raspberry` affiche seulement `RP-003`
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
  - Requête : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`
  - Résultat : les 4 équipements s'affichent.
  - Explication : l'apostrophe saisie ferme la chaîne, et la suite devient du SQL. Ici, `LIKE '%'` suffit à accepter toutes les lignes.
  - Plus grave : une recherche avec `UNION SELECT` affiche les noms et les e-mails des emprunteurs (`injection-sql-avant.png`).
- **Correction appliquée** (copiez la ligne de code) : `$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');` puis `$requete->execute(["%$q%"]);`
- **Résultat après correction** : « Aucun équipement » : le texte est cherché tel quel (`injection-sql-apres.png`)

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : une alerte « XSS » s'ouvre, et le nom est vide dans l'historique (`xss-avant.png`)
- **Explication** : le navigateur reçoit une vraie balise `<script>` et l'exécute. Il ne peut pas savoir qu'elle vient d'un utilisateur.
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>`. `<` devient `&lt;` : le nom s'affiche comme du texte et rien ne s'exécute (`xss-apres.png`).

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

Le code a été écrit par moi et un assistant IA à partir de mes choix de conception. Il m'a présenté des options pour chaque point et j'ai tranché ; les décisions et leurs raisons sont dans `seance-02/CONCEPTION.md`. Il conseillait de réserver `init.php` au terminal : j'ai préféré garder la version du TP, pour ne pas compliquer.

Je n'ai pas posé de question technique pendant cette séance.

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PDOException: SQLSTATE[HY000]: General error: 1 near "écran": syntax error` (`liste.php`, ligne 8) | Recherche « l'écran » dans la version avec concaténation : l'apostrophe ferme la chaîne SQL | Requête préparée | Ne jamais concaténer une valeur saisie dans une requête |
| `Warning: Undefined array key "Prêté"` (`liste.php`, ligne 39) | Essai d'injection envoyé depuis le terminal, qui n'encode pas le « ê » en UTF-8 : la clé n'existe pas dans `$couleurs` | Même essai avec les accents encodés dans l'adresse | Tester les accents dans le navigateur |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, retour de prêt
- **Démarche suivie** : un bouton dans l'historique envoie le prêt à `retour.php` en POST. Une transaction renseigne la date de retour, puis remet l'équipement à « Disponible ». La date n'est modifiée que si le prêt est encore en cours. En GET, la page répond 405.
- **Résultat** (captures dans `journal/seance-02/captures/`) : `detail-pret-enregistre-1280.png` et `detail-retour-1280.png`
- **Limites constatées** : aucune protection CSRF, et un prêt daté dans le futur peut être rendu avant sa date de sortie.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

Réponses données pendant un quiz, corrigées et raccourcies avec l'assistant.

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET demande une page et met les paramètres dans l'adresse, par exemple la recherche `liste.php?q=caméra`. POST envoie les données dans le corps de la requête et sert à modifier quelque chose, comme enregistrer un prêt ou un retour.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Avec une concaténation, une apostrophe saisie peut modifier la requête : c'est l'injection SQL. Avec une requête préparée, la valeur est envoyée à part et reste une simple donnée.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Il transforme les caractères spéciaux du HTML pour que le navigateur les affiche comme du texte : `<` devient `&lt;`. Il évite la faille XSS.

**4. Pourquoi rediriger après un POST réussi ?**

> Pour que F5 recharge une page de lecture au lieu de renvoyer le formulaire.

**5. Différence entre `include` et `require`**

> Si le fichier est introuvable, `include` affiche un avertissement et continue ; `require` arrête tout avec une erreur fatale.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Il y a de la répétition : chaque page refait les mêmes `require`, la connexion et les variables de l'en-tête. Tout est mélangé : `formulaire.php` contient la validation, le SQL et le HTML, ce qui le rend difficile à relire et à modifier.

---

## 9. Bilan

- **Une notion maintenant claire** : la faille XSS, et le rôle de l'échappement à l'affichage
- **Une notion encore floue** : aucune
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune
- **Part du travail assistée par l'IA** (estimation en %) : 50 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Chaque page répète les `require`, la connexion et les variables de l'en-tête.
  2. `formulaire.php` mélange la validation, le SQL et le HTML.
  3. Le tableau `$couleurs` est écrit deux fois, dans `liste.php` et `detail.php`.
- **Question à poser en début de séance 3** : avec un point d'entrée unique, comment empêcher le navigateur d'ouvrir directement `init.php` ou `data/pret.sqlite` ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☑ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☑ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☑ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☑ |
| Échappement et failles XSS | ☐ | ☐ | ☑ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
