# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** |ETU005846  |
| **Nom et prénom** |HERINIAINA Tiavina Todisoa Antonio  |
| **Date** |28/12/2026  |
| **Durée réelle** |environ 3h |
| **Dépôt public** | https://github.com/Tix05/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** |commit partie 6 seance 4 |
| **Système et version de PHP** |Ubuntu / php 8.5.4  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | x | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | x | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | x | ☐ |
| Écrire un test automatisé simple | ☐ | x | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | x | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|20h05 | 1 | Configuration du projet seance 04|Pas de difficulté rencontrée | |
|20h40 | 2 |Ajout du chargeur autoload.php |Pas de difficulté rencontrée | |
|21h09 | 3 |Modification des fichier et creation des fonctions |Difficulté rencontrer sur les fonction et syntaxe |Documenter l'IA |
|22h15 | 4 |Modification du fichier de test models.php |Difficulte sur le code de test  |documenter l'IA |
|22h37 | 5 |Ajout d'un validation de moin de 14 jours pour un pret |aucune difficulté rencontrée | |
|23h01 | 6 |Ajout d'un reponse json d'equipement |aucun difficulté rencontrée | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : static devant une methode signifie que pour ne pas recreer un nouveau objet de cette methode. La difference est que `self::` appele directement la fonction dans un methode tandis que pour `$this->` il faut recreer l'objet pour appeler la fonction.  

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle la fonction chargeur quand je definit un source depuit le dossier App. Il y a une erreur qui dit que Undefined type '(nom du classe faux)'

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : pour qu'elle soit accessible depuis d'autre fichier. On gagne un code plus lisible et plus structurer.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : par exemple dans le views il faut un navigateur pour tester le rendu de l'affichage.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : Un fichier, dans le modele pret. si c'etatit en seance 02 il faut melanger le requete sql avec le html et si chaque page a la fonction pret il falait creer une par une.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies |Aucun retour |oui |
| `grep -rn "Database" app/Controllers app/Views` |Aucun retour |oui |
| `grep -rnE "echo|<html|<div" app/Models` |Aucun retour  |oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` |Aucun retour |oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | | |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : differencier le date de sortie et date de retour et comparer à 14 jours: Fichier : `app/Models/Pret.php` 
- **Même modification dans la séance 2 : fichiers concernés** : 
- **Conclusion sur la séparation des responsabilités** : code plus lisible et plus pratique

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : j'ai écrit les classes Request, Controller, Router, les controleurs et le modèle Pret avec des méthodes static, mais l'application ne marchait pas
- **Prompt envoyé** : suit mon code corrige juste ce qui est a corriger
- **Réponse retenue (résumé)** : les corrections sur mon code : renommer router.php en Router.php, corriger le chemin des vues avec le layout, utiliser les vraies colonnes de la BDD, mettre la validation dans Pret::valider() et écrire la table des routes avec [Classe::class, 'méthode']
- **Réponse rejetée ou modifiée, avec la raison** : la première proposition réécrivait tout avec des constructeurs et j'ai tester de supprimer car c'etait encore inutile
- **Vérification effectuée (documentation, test, relecture du code)** : relecture du code et test de toutes les routes
- **Apprentissage (une phrase, avec vos mots)** : j'ai compris comment le routeur appelle une méthode de controleur avec [Classe::class, 'méthode'] et que le nom du fichier doit etre exactement le nom de la classe pour l'autoload

### Échange n° 2

- **Partie / niveau** : partie 4 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : j'ai commencé le fichier tests/modeles.php avec le define de DB_FILE vers un fichier temporaire mais je ne savais pas comment continuer le test
- **Prompt envoyé** : comment faire un test avec des models
- **Réponse retenue (résumé)** : un script avec la fonction verifier() qui affiche OK ou ÉCHEC, une copie du tableau du pret pour chaque cas d'erreur, la suppression de la base temporaire avec unlink() et exit(1) en cas d'échec
- **Réponse rejetée ou modifiée, avec la raison** : la première version était trop compliquée pour moi (opérateur + sur les tableaux, comparaison des messages exacts), j'ai demandé une version plus simple.
- **Vérification effectuée (documentation, test, relecture du code)** : exécution de php tests/modeles.php (toutes les vérifications OK, code de sortie 0) et vérification que la vraie base data/pret.sqlite n'a pas changé
- **Apprentissage (une phrase, avec vos mots)** : je sais maintenant tester les modèles sans navigateur en utilisant une base temporaire

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C
- **Démarche suivie** : creation du fonction json dans le Controller.php puis utilisation de cette fonction dans EquipementController.php en ajoutant le valeur Equipements::tous puis declaration du chemin dans routes pour afficher dans le navigateur le donnée json.
- **Résultat** (captures dans `journal/seance-04/captures/`) :
- **Limites constatées** : pas de limite

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> le modele sert a recuperer et envoyer des données(requete SQL), vue sert a afficher l'interface graphique et les templates, controleur sert a liée le modèle et le vue

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> le modèle ne contient ni HTML ni methode HTTP, et le contrôleur comme la vue n'écrivent jamais de SQL c'est a dire que il passe toujours par le modèle

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> le role du chargeur automatique est de bien definir le nom du classe au cas ou elle est fausse. le role de l'association d'une fichier à une classe est que le code reste lisible et pratique.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> car la teste du modèle depend du test des requete mais le navigateur attend les données et le rendu seulement.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> une méthode static s'appelle sans objet comme Equipement::tous() et une méthode d'instance a besoin d'un objet comme $stmt->execute().

**6. Deux limites de ce MVC fait maison**

> tout les fonctions repose sur static et difficile a gerer si la base change surtout pour les tests et pas de protection sur les formulaire

---

## 9. Bilan

- **Une notion maintenant claire** : le fonctionnement de bout en bout d'un methode MVC
- **Une notion encore floue** : les fichiers de teste
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 40%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le router
  2. La validation
  3. Le chargeur automatique
  3.
- **Question à poser en début de séance 5** : difference du MVC fait maison et du Flight qui gere un MVC ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | x | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | x | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | x | ☐ |
| Écrire un test automatisé simple | ☐ | x | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | x | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
