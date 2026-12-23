# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** |ETU005846 |
| **Nom et prénom** |HERINIAINA Tiavina Todisoa Antonio |
| **Date** |23/12/2026 |
| **Durée réelle** | Environ 3h|
| **Dépôt public** |https://github.com/Tix05/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | seance-02|
| **Système et version de PHP** | Linux et mac OS php 8.6.1|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | x |
| Connexion et requêtes avec PDO | ☐ | x | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | x | ☐ |
| Traitement d'un formulaire POST | ☐ | x | ☐ | ☐ |
| Échappement et failles XSS | ☐ | x | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|09h05 | 1 |remplissage des trou | les synthaxe php |Demander à l'IA de m'apprendre certaine syntax php |
|09h30 | 2 |mise en place du code php dans liste.php |Aucun difficulté | |
|09h50 | 3 |ajout formulaire d'ajout dans formulaire.php | Difficulté rencontrée sur le syntaxe php | Demander à l'IA de m'apprendre certaine syntaxe php |
|13h25 | 4 |Afficher les information des équipements dans detail.php | Difficulté rencontrée sur le syntaxe|Demander à l'IA de m'apprendre certaine syntaxe php |
|13h43 | 5 |Ajouter footer et header dans include| Aucun difficulté rencontré | |
|14h10 | 6 |Tester la faille XSS | sur le compréhension du faille XSS |Se documenter sur la faille |
|16h22 | 7 |Ajouter un tableau de bord dans index.php| Pas de difficulé | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La différence est que la base est recréée chaque fois que le script est lancé. Son role est de catcher l'erreur du BDD. Elle n'est pas versionné car elle est ajouter dans .gitignore ou tout les fichier declarer dedans son ignorer par git. 

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :`<?= ... ?>` sert à afficher un valeur dans un balise html tandis que `<?php echo ... ?>` est utilisé pour les boucle et condition. `(int)` est devant `$eq['id']` pour que le resultat soit toujours un entier. 

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Non car la modification est deja en base et le F5 actualise la page en fesant get et le resultats est different.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 22 lignes était identique. include permet à la page de se charger meme si il y a un erreur tandis que avec require la page ne se charge jamais.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non car l'échappement HTML est nécessaire. Il faut les 2 car l'autre protege le base de donnee tandis que l'echappment protege le navigateur de l'user.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | | |
| E-mail invalide | | |
| Retour antérieur à la sortie | | |
| Prêt valide : prêt enregistré, état de l'équipement modifié | | |
| Actualisation (F5) après enregistrement | | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | | |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** : 
- **Valeur enregistrée** :
- **Comportement observé dans la page** : le texte n'est pas afficher
- **Explication** : Si il n'y as pas d'echappement cette script serait executer au lieu de l'interpreter comme un simple texte
- **Correction appliquée et résultat** : ajout de l'echappement et elle interprete cela comme un simple texte en base

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 3/2
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** : Propose moi des syntaxes PHP pour que je puisse comprendre le PHP
- **Réponse retenue** (résumé) : code avec explication
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : relecture du code
- **Apprentissage** (une phrase, avec vos mots) : 

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : copier le template de liste.php après cela nettoyage puis création du requete pour récuperer le nombre par états en utilisant count() et grouper selon les états
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** : Pas de limites

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> LA difference entre GET et POST est GET : pour recuperer des données POST : pour envoyer des données. dans liste.php : $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) et pour le POST le formiulaire dans formulaire.php.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> Il faut rediriger pour voir le donnée directement à jour dans la liste.

**5. Différence entre `include` et `require`**

> La difference est que include charge toujours la page meme si il y a des warning ou erreur tandis que require est le contraire, elle ne charge jamais la page au cas ou il y a un erreur.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> exemple index.php au lieu de utiliser des balise semantique, l'utilisation directe de p et de span.

---

## 9. Bilan

- **Une notion maintenant claire** : les gestion des faille
- **Une notion encore floue** : les requêtes préparées
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 30 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.manque de syntaxe php
  2.logique des contexte
  3.
- **Question à poser en début de séance 3** : Ma comprehension de syntaxe est ok?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | x | ☐ |
| Connexion et requêtes avec PDO | ☐ | x | ☐ | ☐ |
| Requêtes préparées | ☐ | x | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | x | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
