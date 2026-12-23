# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** |ETU005846|
| **Nom et prénom** |HERINIAINA Tiavina Todisoa Antonio|
| **Date** |22/12/2026|
| **Durée réelle** | 2h|
| **Dépôt public** |https://github.com/Tix05/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |seance-01 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | x | ☐ |
| Formulaire HTML | ☐ | ☐ | x | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | x | ☐ |
| Grille Bootstrap | ☐ | ☐ | x | ☐ |
| Tests responsive | ☐ | ☐ | x | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|20:44 | 1 |Remplissage des trous | pas de difficulté | |
|21:10 | 2 |remplissage des trou | pas de difficulté | |
|21:20 | 3 |amelioration du style de liste.html avec tailwind |choix du classe tailwind |essayer par classe ce qui rend le bon style |
|21:59 | 4 |Tester la responsivité de la page liste.html | pas de difficulté | |
|22:20 | 5 |mise en place de la page detail.html | pas de difficulté | |
|22:43 | 6 |mise en place du fonctionnalité de changement de theme |un peu de difficulté sur le mise en place du methode de changement de theme pour tailwind | Documentation de tailwind |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : la balise meta viewport sert a preciser au navigateur la taille réelle de l'écran sur un appareil mobile.
> Il faut séparer thead et tbody pour differencier l'en tête et le corps pour les données du tableau.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : la différence est que l'Id sert à donner une identifiant unique à un élement tandis que name permet d'attribuer un nom à un élement. C'est name qui va servir à PHP pour les formulaire. 

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie a la largeur 640px.
> la classe qui commande ce seuil est le sm:flex-row

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 3/2
- **Essai seul avant le prompt** (durée, résultat) : 10
- **Prompt envoyé** : propose moi des style d'amelioration pour une tableau et comment faire pour ajouter un overflow-x sur un tableau ?
- **Réponse retenue** (résumé) : ce qui est la solution pour le overflow-x
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : test dans le navigateur (reponsivité)
- **Apprentissage** (une phrase, avec vos mots) : j'ai appris à mettre scroller la partie x d'un tableau

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Utilisation de tailwind de switch de theme dark et ajout du bouton de switch de theme dans le header puis mise en place du code JS
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** : pas de limite

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> header : pour creer un en tete du page; footer : pour creer le bas su page; main : pour creer le corps du page; nav : pour les bloc de navigation du page. 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> pour l'accessibilité.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 500px : pas d'effet et pour le 900px le contenu se divise en 6 colonne

**4. Différence entre `container` et `container-fluid`**

> le container pour declarer un largeur maximum tandis que container-fluid prend tout la largeur

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> Interet du framework css est la rapidité pour le mise en place des style sur la balise sans reecrire a chaque fois dans le fichier css et le cout est que si pas d'organisation et de priorité on peut se perdre.

---

## 7. Bilan

- **Une notion maintenant claire** : que les balise a son propre utilisation dit semantique.
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : sur l'ajout de theme dark environ 30 %
- **Question à poser en début de séance 2** : 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | x |
| Formulaire HTML | ☐ | ☐ | ☐ | x |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | x | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | x |
| Tests responsive | ☐ | ☐ | ☐ | x |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
