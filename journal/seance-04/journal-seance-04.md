# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003274 |
| **Nom et prénom** | JEAN FRANCOIS Manakasina Judicaël |
| **Date** | 30/12/2026 |
| **Durée réelle** | Environ 2 h |
| **Dépôt public** | https://github.com/ManaJudy/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | `bf5e206` (dernier commit de code) |
| **Système et version de PHP** | Windows 11, PHP 8.2.12 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☑ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☑ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☑ | ☐ |
| Écrire un test automatisé simple | ☑ | ☐ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☑ | ☐ | ☐ |

Les trois limites de la séance 3, et ce qu'elles deviennent :

1. Le SQL était écrit dans les actions : c'est la limite que j'avais repérée comme traitée par cette séance. Il est maintenant dans les modèles.
2. Les actions étaient des fonctions globales dans un seul fichier : traitée aussi, elles deviennent des méthodes de contrôleurs.
3. Rien n'était organisé par objet : traitée aussi, équipements et prêts ont chacun leur modèle et leur contrôleur.

---

## 2. Journal des étapes

| Heure du commit | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 01:17 | 1 | Connexion (`Database`) et modèle `Equipement` | Aucune | — |
| 01:17 | 2 | Chargeur automatique, configuration, point d'entrée, essai avec `essai.php` | Aucune | — |
| 01:18 | 3 | `Request`, `Controller`, `Router`, trois contrôleurs, modèle `Pret`, vues déplacées | Un prêt modifie deux tables : quel modèle change l'état de l'équipement ? | `Pret` ouvre la transaction et appelle `Equipement::reserver()` |
| 01:18 | 4 | Tests des modèles sur une base temporaire | Windows refuse de supprimer une base SQLite encore ouverte | Méthode `Database::fermer()`, appelée avant la suppression |
| 01:18 | 5 | Règle des 14 jours, audit des dépendances | Le troisième `grep` du TP ne peut rien trouver | Motif écrit entre guillemets simples (section 3) |
| 01:19 | 6 | Défi B : page des prêts en retard | Un test échouait | Le test était faux, pas le code (section 6) |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> La méthode appartient à la classe et non à un objet : on l'appelle directement, sans `new`, comme `Equipement::trouver(3)`. La propriété statique permet d'ouvrir la connexion une seule fois par requête HTTP, puis de réutiliser la même partout. `self::` désigne la classe elle-même (ses constantes, ses éléments statiques), alors que `$this->` désigne l'objet en cours : il n'existe pas dans une méthode statique.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Quand le code utilise pour la première fois une classe que PHP ne connaît pas encore. Si le nom ne correspond pas, le chargeur ne trouve pas le fichier et ne charge rien, donc PHP s'arrête avec une erreur « Class not found ». Windows ignore les majuscules dans les noms de fichiers, mais pas Linux.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Le routeur l'appelle de l'extérieur, sur un objet `Controller`, pour afficher les erreurs 404 et 405. `vue()` et `rediriger()` ne servent qu'à l'intérieur des contrôleurs, donc `protected` suffit. Avec la validation dans le modèle, les règles sont écrites à un seul endroit : on peut les réutiliser, les modifier facilement et les tester sans navigateur.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Les contrôleurs, le routeur, les vues et les redirections, car le script appelle seulement les modèles, sans requête HTTP. En plus, `erreur()` et `rediriger()` font un `exit`, ce qui arrêterait les tests. Il faudrait un outil qui envoie de vraies requêtes.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Un seul : `app/Models/Pret.php`. Dans la séance 2, il aurait aussi fallu modifier un seul fichier, `formulaire.php`, mais la règle y serait mélangée au SQL et au HTML. Je n'ai pas su répondre seul à cette question pendant le quiz : je l'ai comprise à la correction.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 26 écrites, 26 réussies | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucune ligne | Oui |
| `grep -rnE "echo\|<html\|<div" app/Models` | Aucune ligne | Oui |
| `grep -rnE "\$_GET\|\$_POST" app/Models app/Views` | Aucune ligne, mais cette commande ne trouve rien non plus dans `app/Core`, qui contient ces mots | Voir ci-dessous |
| `grep -rnE '\$_GET\|\$_POST' app/Models app/Views` | Aucune ligne, et 2 lignes dans `app/Core` : la commande corrigée fonctionne | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | 40 requêtes rejouées sur les deux versions : mêmes codes, mêmes redirections, même HTML, hors lien « Retards » du menu | Oui |

Entre guillemets doubles, le terminal transforme `\$` en `$`, qui veut dire « fin de ligne » dans une expression régulière. Le motif ne peut donc correspondre à rien.

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : constante `DUREE_MAX` et condition dans `Pret::valider()`. Un seul fichier : `app/Models/Pret.php`. Deux vérifications ont ensuite été ajoutées dans `tests/modeles.php`.
- **Même modification dans la séance 2 : fichiers concernés** : un seul aussi, `seance-02/formulaire.php`
- **Conclusion sur la séparation des responsabilités** : elle ne réduit pas toujours le nombre de fichiers à modifier. Elle dit où chercher, permet de tester la règle seule et évite de la recopier si un autre écran crée des prêts.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

Le code a été écrit par moi et un assistant IA à partir de mes choix de conception. Il m'a présenté des options pour chaque point, avec une recommandation, et j'ai tranché ; les décisions et leurs raisons sont dans `seance-04/CONCEPTION.md`. J'ai suivi ses trois recommandations.

Je n'ai pas posé de question technique pendant cette séance.

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `ÉCHEC  enRetard() ignore un prêt rendu` (`tests/modeles.php`) | Le test attendait une liste vide, mais le prêt créé juste avant par les tests était lui aussi en retard à la date choisie | Le test vérifie seulement que le prêt n° 3 n'est plus dans la liste | Tenir compte de ce que les tests précédents ont laissé dans la base |

Aucune erreur PHP ou SQL pendant la séance.

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, prêts en retard
- **Démarche suivie** : `Pret::enRetard()` cherche les prêts non rendus dont la date de retour prévue est passée et calcule le nombre de jours de retard. `PretController::retards()` transmet la liste à la vue `retards.php`, à l'adresse `/prets/retards`. Un prêt est en retard à partir du lendemain de la date prévue. La méthode accepte une date en paramètre, ce qui permet de la tester sans dépendre du jour.
- **Résultat** (captures dans `journal/seance-04/captures/`) : `retards-1280.png` et `retards-360.png`. Le prêt de Hery apparaît avec 10 jours de retard.
- **Limites constatées** : sur mobile, il faut faire défiler le tableau pour voir le retard. Aucun rappel n'est envoyé à l'emprunteur.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

Réponses données pendant un quiz, corrigées et complétées avec l'assistant.

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le modèle gère les données et les règles. La vue affiche le HTML. Le contrôleur coordonne : il lit la requête, appelle le modèle, puis choisit la vue ou la redirection.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Le modèle ne doit pas produire de HTML ni lire la requête. La vue ne doit pas interroger la base ni appeler les modèles : elle affiche seulement ce que le contrôleur lui donne.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Il charge le fichier d'une classe quand on l'utilise, sans `require` à écrire. Il enlève le préfixe `App\`, remplace les `\` par des `/`, puis ajoute le dossier `app/` devant et `.php` à la fin. `App\Models\Pret` donne `app/Models/Pret.php`, chargé si le fichier existe.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> C'est rapide, on peut relancer les tests quand on veut, et on vérifie les règles directement, sans remplir de formulaire. En plus, les tests utilisent une base temporaire, donc la vraie n'est jamais touchée.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode `static` s'appelle sur la classe : `Pret::valider()`. Une méthode d'instance s'appelle sur un objet créé avec `new` : `repartir()` du `Router`.

**6. Deux limites de ce MVC fait maison**

> Les modèles appellent directement `Database`, donc on ne peut pas les tester sans une vraie base SQLite. Et il n'y a aucune protection CSRF.

---

## 9. Bilan

- **Une notion maintenant claire** : tester un modèle sans navigateur, que je n'avais jamais fait
- **Une notion encore floue** : comparer l'effort de modification entre deux organisations du code ; je n'ai pas su le faire seul pendant le quiz
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune signalée
- **Part du travail assistée par l'IA** (estimation en %) : 50 %
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routeur (`Router`)
  2. La lecture de la requête (`Request`)
  3. Le petit outil de tests (`verifier()`)
- **Question à poser en début de séance 5** : aucune pour l'instant

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☑ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☑ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☑ |
| Écrire un test automatisé simple | ☐ | ☐ | ☑ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☑ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
