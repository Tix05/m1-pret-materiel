# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** |ETU005846  |
| **Nom et prénom** |HERINIAINA Tiavina Todisoa Antonio  |
| **Date** |  23/12/2026|
| **Durée réelle** | |
| **Dépôt public** |https://github.com/Tix05/m1-pret-materiel  |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** |Linux et mac OS 8.6.1(mac) 8.5.4(Linux)  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | x | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | x| ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | x | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | x | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | x | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|20h16 | 1 |Initialisation de l'application |Sur la methode de connexion au  BDD |Documenter avec l'IA |
|20h44 | 2 |Configuration des routes |sur la configuration du router.php |Documentation avec IA |
|21h26 | 3 |Configuration du projet de base |Difficulté sur les fonction dans helpers |Documenter l'IA |
|22h15 | 4 |Completion de code dans le tableau | Aucun difficulté rencontré | |
|17h28 | 5 |Tester les differentes routes apres avoir mis la base dans le dossier public | pas de difficulé rencontrer |
|18h03 | 6 |Ajouter la feature de message de confirmation | sur l'utilisation du fonction session_start() | Documenter avec l'IA |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : il y a un methode GET qui s'affiche avec le cle URI, chemin et requete et a chaque changement du lien les valeur change et quand c'est ceci `/equipements/3?q=cam` le requete a une valeur. /public est devenu la racine du serveur car on a declarer dans /public/index.php le endpoint du requete HTTP.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : le `...` est un argument de tableau, on ne connait pas à l'avance ce qui vas arrivé et c'est lui qui gère. Il faut declarer 404 si l'URL n'existe pas et le 405 si l'URL existe mais pas la bonne methode. Car le parametre arrive en string et c'est pour la comprehension qu'i faut convertir en entier.


**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : 5 sont accessible ce qui sont dans templates à part layout car layout gère le header et footer pour tout les pages. chaque page ne contient maintenant que le corps du page (main).

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Il ne faut pas mettre les donnée sensible dans le dossier public car c'est dans cette partie que le serveur à accès il faut donc mettre ailleure sauf dans public et mentionner dans gitignore les fichier sensible par exemmple la base les environnement.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` |200 |200 |
| `GET /equipements/` |200 |200 |
| `GET /equipements/3?q=x` |200 |200 |
| `GET /equipements/999` |404 |404 |
| `GET /equipements/abc` |404 |404 |
| `POST /equipements` |405 |405 |
| `GET /prets/3/retour` |405 |405 |
| `POST /prets/3/retour` (prêt déjà rendu) |404 |404 |
| `GET /index.php` |404 |404 |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :
- **Explication du risque** :
- **Règle d'architecture retenue** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1,2,3
- **Essai seul avant le prompt (durée, résultat)** : j'ai essayer de coder sans me documenter mais il y avait plein d'erreur et je suis perdue
- **Prompt envoyé** : Peut tu me proposer des code de php sur (pour chaque partie) pour que je puisse me documenter et expliquer les syntaxe
- **Réponse retenue (résumé)** : Des exemples de code PHP accompagnés d'explications sur les syntaxes et leur fonctionnement notamment pour la connexion à la base de données, la configuration des routes et les fonctions helpers
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture des explications comparaison avec mon code et tests de fonctionnement dans le navigateur
- **Apprentissage (une phrase, avec vos mots)** : J'ai pu comprendre certaine syntaxe et organiser mon code

### Échange n° 2

- **Partie / niveau** : partie 6 / niveau 3
- **Essai seul avant le prompt (durée, résultat)** : 10 min / je ne sais pas comment declarer avec session_start()
- **Prompt envoyé** : comment utiliser session_start avec php ?
- **Réponse retenue (résumé)** : la fonction pour l'utilisatin du fonction
- **Réponse rejetée ou modifiée, avec la raison** : les explication inutile
- **Vérification effectuée (documentation, test, relecture du code)** : verifier la fonction pour enregistrer un pret
- **Apprentissage (une phrase, avec vos mots)** : je sais maintenant créer un session et l'appliquer

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Documentation sur session_start() / demander des exemple pour appliquer cette fonction / corriger mon code.
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** : pas de limite constaté

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entrée unique est le index.php dans le dossier public. il resout le protection des donnée sensible on appliqquant un seul point d'entrée, dans la seance 02 tout les fichier est accessible via le serveur.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Car c'est le seul point d'entrée par le serveur

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Elle contient tout les chemin du routes pour l'isoler il faut utiliser la fonction parse_url pour extraire proprement.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> La difference est que 404 veut dire que c'est introuvable tandis que 405 est trouve mais methode non autorisé.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start permet d'ouvir la memoire et ob_get_clean pour recuperer ce qqui est dans le memoire puis fermer

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> premiere defaut : la declaration des require_once dans index.php qui peut provoquer un collision de nom
deuxieme defaut : le sql dans les actions n'est pas pratique car elle melange le contexte logique et la recuperation des données

---

## 9. Bilan

- **Une notion maintenant claire** : l'utilisation de chaque fichier separer et la creation du point d'entrée.
- **Une notion encore floue** : l'organisation d'un vrai projet
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 40 %
- **Trois limites de mon code actuel (pour la séance 4)** : pas de limite
  1.
  2.
  3.
- **Question à poser en début de séance 4** : comment mettre en place le MVC dans mon projet seance 03

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | x | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | x | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | x | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | x | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | x | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
