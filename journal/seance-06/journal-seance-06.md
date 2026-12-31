# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** |ETU005846  |
| **Nom et prénom** |HERINIAINA Tiavina Todisoa Antonio  |
| **Date** |30/12/2026  |
| **Durée réelle** | Environ 3h|
| **Dépôt public** |https://github.com/Tix05/m1-pret-materiel/  |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | commit la derniere partie du seance 6|
| **Système et version de Docker** |Ubuntu / Docker 29.10.2  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | x | ☐ |
| Lire un `Dockerfile` | ☐ | x | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | x | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | x | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | x | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|20h11 | 1 |Configuration du permier conteneurs |la comprehension du commande -v |Documenter Docker |
|20h30 | 2 |Comprehension du dockerfile |La comprehension de chaque ligne de dockerfile |Documenter avec l'IA |
|21h06 | 3 |Docker compose et configuration |La composition de docker-compose.yml |se documenter sur cette fichier |
|21h42 | 4 |Persistance des données |Aucune difficulté rencontré | |
|22h15 | 5 |couche et cache |sur le regard des couche |bien regarder le log apres reconstruction |
|11h31 | 6 |defis | | |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : l'option --rm sert à supprimer automatiquement un conteneur. l'option -v permet de monter un dossier dans un conteneur. Parce que le conteneur du docker a sa propre version de PHP.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : il faut les copier car les dependances ne sont pas fixe il peuvent changer pas comme le code. Tout les stages sont marque CACHED. parce que c'est index.php dans public/ le point d'entrer.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : parce que c'est le principe de docker, ou tout les machine peuvent lancer mon application si c'est dans le code c'est possible que les autres machines ne peuvent pas lancer mon application mais avec l'environnement partager tout peut lancer. docker compose down deconnecte et supprime les conteneur tandis que avec -v initialise tout du debut.

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse : dans var/lib/docker/nom du donnee. C'est le pret.sqlite qui merite un volume.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : A chaque modification apres copy tout les couche est reinitialiser meme composer install .

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` |200 |oui |
| Logs du premier démarrage : création de la base |base creer |oui |
| Logs d'un second démarrage : pas de recréation |pas de deuxieme creation juste des logs de docker |oui |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? |oui present |oui |
| `docker compose down -v` puis `docker compose up` : état de la base |base initialiser |oui |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) |se lance toujours grace au condition |oui |
| `php tests/modeles.php` sur la machine hôte | tout les test passe| oui |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** : il dit que le volumes est undefined.
- **Expérience B : durée de la 2e construction sans modification** : 0.8 s
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :4 couche apres modification d'une vue (                        0.0s
 => [stage-0 10/13] COPY . .                                                           0.1s
 => [stage-0 11/13] RUN composer dump-autoload --optimize     && mkdir -p data     &&  0.6s
 => [stage-0 12/13] COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh             0.1s
 => [stage-0 13/13] RUN chmod +x /usr/local/bin/entrypoint.sh)

et 6 couche apres modification de composer.json ([stage-0  8/13] COPY composer.json composer.lock ./                                0.1s
 => [stage-0  9/13] RUN composer install --no-dev --no-scripts --no-autoloader --pref  4.2s
 => [stage-0 10/13] COPY . .                                                           0.1s
 => [stage-0 11/13] RUN composer dump-autoload --optimize     && mkdir -p data     &&  0.5s
 => [stage-0 12/13] COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh             0.0s
 => [stage-0 13/13] RUN chmod +x /usr/local/bin/entrypoint.sh)

- **Expérience B : taille de l'image et couche la plus lourde** :
`<missing>      11 days ago         RUN /bin/sh -c set -eux;  apt-get update;  a…   365MB     buildkit.dockerfile.v0 et seance-06-web:latest   b5f35c2ef548        775MB          196MB`
---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 2/1
- **Essai seul avant le prompt (durée, résultat)** : 4 min environ et erreur de code
- **Prompt envoyé** : exemple de Dockerfile avec php et composer
- **Réponse retenue (résumé)** : les exemple de code dans Dockerfile
- **Réponse rejetée ou modifiée, avec la raison** : les explication
- **Vérification effectuée (documentation, test, relecture du code)** : le code ne met plus d'erreur
- **Apprentissage (une phrase, avec vos mots)** : je comprends maintenant comment dockerfile est initialiser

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

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : mise en place du healthcheck dans docker-compose.yml puis redemmarage du conteneur et verification
- **Résultat** (captures dans `journal/seance-06/captures/`) :
- **Limites constatées** : pas de limites

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> si par exemple en prend notre projet le conteneur c'est l'application et l'image c'est le modele qui lance le php

**2. Rôle d'un volume et exemple de donnée à y placer**

> Le role de volumes est de stocker les donnees de l'application par exemple pour notre application le pret.sqlite

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> car docker garde chaque etape en cache et si une etape est modifier tout est reconstruit a partir de cette etape et c'est pour ca qu'il influence la durée de construction

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> pour changer la configuration sans modification de code

**5. À quoi sert un fichier `.dockerignore` ?**

> Il liste les fichier à ne pas copier dans l'images

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> L'avantage est que mon application marche sur tout les machines mais parfois elle occupes d'avantages espace disque

---

## 9. Bilan

- **Une notion maintenant claire** : L'utilité de Docker
- **Une notion encore floue** : la configuration de Docker si par exemple un autre type d'application
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 20 %
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1.sqlite facile à installer 
  2.avec sqlite facile a definir le DB_FILE
  3.un serveur peut gerer plusieur requete tandis que sqlite n'ecrit qu'une seul fois
- **Question à poser en début de séance 7** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | x |
| Lire un `Dockerfile` | ☐ | x | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | x | ☐ |
| Utiliser un volume pour conserver des données | ☐ | x | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | x | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-06/` du dépôt public
- [x] Captures dans `journal/seance-06/captures/`
- [x] Sources placées dans `seance-06/`, commits poussés
- [x] Tag `seance-06` créé et poussé
