# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** |ETU005846  |
| **Nom et prénom** |HERINIAINA Tiavina Todisoa Antonio  |
| **Date** |29/12/2026  |
| **Durée réelle** |environ 3h |
| **Dépôt public** |https://github.com/Tix05/m1-pret-materiel  |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** |commit partie 6 seance 4 |
| **Système et version de Composer et PHP** |Ubuntu / Composer 2.11.4 / PHP 8.6.1  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | x | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | x | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | x | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | x | ☐ |
| Comparer code maison et framework | ☐ | x | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|19h42 | 1 |Initialisation du micro framework Flight avec composer |Pas de difficultté rencontrer | |
|19h59 | 2 |Creation du route flight |Difficulté sur l'utilisation de flight |Documenter sur flight |
|21h22 | 3 |migration des controleur et vues |pas de difficulté | |
|21h45 | 4 |Remplissage du tableau dans un brouillon et conclusion dans le journal |Pas de difficulté | |
|21h57 | 5 |comprehension du code flight |Difficulte a retrouver les fonction utiliser |faire un recherche des fonction dans le code |
|22h21 | 6 |Creation du api json qqui renvoir un donnee json d'un eqquipement precis |pas de difficulté | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : `composer.lock` contient les differents type de dépendance et library utile à flight. il faut versionné pour que les utilisateurs utilisent le bon library. composer install sert à installer tout les dépendance nécessaire et composer update met à jour les dépendance. 

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qqui le fait. elle fait internal serveur error. 127.0.0.1:59926 [500]: GET /equipements/2 ca veut dire que la fonction attent un int au lieu de string et le php plante.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : avec flight il fait la lecture de la requete et la redirection mais je dois toujours écrire moi-même les modèles et les requêtes SQL, la validation du formulaire, la session, et les fonctions afficher() et erreur() pour la mise en page. Ma conclusion est que flight est ideale pour la partie technique mais il ne connaît pas les règles de mon application comme la limite de 14 jours pour un pret

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : les 2 donne 405 quand j'ai fait le methode not allowed mais flight donne un simple texte et je dois aussi ecrire /d+ sans () sinon il recoit vide. La documentation donne juste comment utiliser flight mais le code source decrit comment le code fonctionne.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200| oui|
| `GET /equipements/2` |200 |oui |
| `GET /equipements/abc` |404 |oui |
| `GET /equipements/999` |404 |oui |
| `POST /prets/nouveau` avec des données invalides | 500|non |
| `POST /prets/nouveau` avec des données valides (code de redirection) |500 |non |
| `GET /prets/3/retour` (route déclarée en POST seulement) |method not allowed |oui |
| `php tests/modeles.php` | tout ok| oui|

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : vendor/flightphp/core/flight/net/Route.php ligne 156 @id:[0-9]+ devient (?P<id>[0-9]+)
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : vendor/flightphp/core/flight/Engine.php lignes 701-702
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : vendor/flightphp/core/flight/Engine.php lignes 928

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 2/niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 10 min environ route ne marche pas
- **Prompt envoyé** : comment creer des route avec flight ?
- **Réponse retenue (résumé)** : une route s'écrit avec Flight::route('GET /equipements/@id:\d+', [EquipementController::class, 'detail']) : la méthode HTTP, l'adresse, puis le contrôleur et sa méthode. Il ne faut pas mettre de parenthèses autour de \d+, sinon l'identifiant arrive vide
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait @id:[0-9]+ j'ai gardé @id:\d+ car c'est la même chose et je l'utilisais déjà en séance 4
- **Vérification effectuée (documentation, test, relecture du code)** :test de /, /equipements, /equipements/2 et /equipements/abc dans le navigateur
- **Apprentissage (une phrase, avec vos mots)** : avec flight je déclare l'adresse et la méthode à appeler et c'est flight qui crée le controleur et lui envoie l'identifiant en texte

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- 
- **Démarche suivie** : Creation du fonction apiWithId pour recuperer l'equipement en json
- **Résultat** (captures dans `journal/seance-05/captures/`) : 
- **Limites constatées** : Pas de limite

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer dans PHP sert à la gestion de dependance et installe les library pour un projet.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> parce queq c'est composer.lock qui garde tout les version des dependances qui fait fonctionner le projet correctement.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> grace a la fonction route de flight qui gere a la fois le requete http et qui appele le classe du controleur.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> flight affiche un simple texte tandis que dans la seance 4 elle renvoie code 405 seulement.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Requete SQL, validation du formulaire

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> un micro framework est ideale pour la partie technique mais il ne connaît pas les règles de mon application.

---

## 9. Bilan

- **Une notion maintenant claire** : l'utilite d'un micro framework
- **Une notion encore floue** : les different autre fonction de flight
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : environ 30%
- **Résultat de l'installation de Docker (pour la séance 6)** : 
  1. apres la commande sudo docker run hello-world il y a un message de docker.
- **Question à poser en début de séance 6** : comment gerer les dependance avec docker.

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | x | ☐ |
| Déclarer des routes avec contraintes | ☐ | x | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | x | ☐ |
| Lire le code source d'une bibliothèque | ☐ | x | ☐ | ☐ |
| Comparer code maison et framework | ☐ | x | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
