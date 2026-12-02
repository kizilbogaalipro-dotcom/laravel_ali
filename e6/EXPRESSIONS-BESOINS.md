# BTS SIO SLAM — BiblioTech
## Expressions des besoins E6 — document candidat

> Trois situations d'entraînement, à traiter dans l'ordre des séances. Pour chacune, préparez
> la première phase d'échanges comme une présentation de votre compréhension du besoin et de
> la solution envisagée. Le corrigé enseignant est fourni dans un document séparé.

---

## Fiche 1 — Vitrine des nouveautés
### Après la séance 1 — Routes, contrôleurs et vues

> **De :** Mme Lefèvre, responsable de la médiathèque BiblioTech  
> **À :** Vous, développeur ou développeuse chargé(e) de l'évolution de l'application  
> **Objet :** Mettre les nouveautés en valeur sur le site

### Situation professionnelle

BiblioTech propose déjà un catalogue en ligne. Les usagers consultent les ouvrages, mais les
livres récemment acquis sont difficiles à repérer. Mme Lefèvre souhaite leur consacrer une place
visible sur le site, sans retirer l'accès au catalogue existant.

### Besoin exprimé

1. Présenter sur la page d'accueil une sélection des livres les plus récents.
2. Permettre de consulter la liste des nouveautés sur une page dédiée.
3. Dans le catalogue, rendre les ouvrages récents faciles à repérer et à consulter.
4. Pour chaque nouveauté, afficher sa couverture lorsqu'elle est disponible, son titre, son
   auteur et son année de publication.
5. Depuis la liste, permettre d'accéder à la fiche de chaque ouvrage et à ses informations.

### Votre rôle

Vous intervenez comme développeur ou développeuse de l'application Laravel. Vous devez proposer
une évolution cohérente avec l'architecture existante et préserver les pages déjà en service.

### Première phase — Présenter et expliquer

Présentez les changements envisagés pour :

- les routes de `web.php` ;
- le contrôleur chargé de fournir les ouvrages aux pages ;
- les vues Blade de la page d'accueil, de la page des nouveautés et, si nécessaire, du catalogue ;
- la navigation entre les listes et les fiches des livres ;
- la vérification du résultat dans un navigateur.

Précisez comment vous identifiez les ouvrages récents à partir des données actuellement
disponibles et comment vous traitez une couverture absente.

### Deuxième phase — Réaliser et vérifier

Après validation de votre proposition, mettez en œuvre les modifications retenues. Vérifiez
l'affichage sur un navigateur avec plusieurs ouvrages, dont un sans couverture, et contrôlez que
les fiches existantes restent accessibles.

---

## Fiche 2 — Données des nouveautés et liens avec les auteurs
### Après la séance 2 — Base de données et Eloquent

> **De :** Mme Lefèvre, responsable de la médiathèque BiblioTech  
> **À :** Vous, développeur ou développeuse chargé(e) de l'évolution de l'application  
> **Objet :** Fiabiliser les données affichées dans la vitrine

### Situation professionnelle

La première version de la vitrine permet de consulter les nouveautés, mais l'équipe souhaite
mieux structurer les informations du catalogue. Elle doit pouvoir distinguer les ouvrages mis en
avant et relier chaque livre à un auteur enregistré une seule fois.

### Besoin exprimé

1. Ajouter aux livres une information permettant de savoir s'ils sont mis en avant comme
   nouveautés.
2. Relier chaque livre à un auteur enregistré dans la base, plutôt que de répéter son nom dans
   chaque fiche.
3. Conserver les informations utiles à l'affichage : titre, nom de l'auteur, année de
   publication et couverture éventuelle.
4. Récupérer les nouveautés avec les données de leur auteur et afficher ces informations sur la
   page dédiée.
5. Prévoir un affichage lisible des ouvrages, avec un accès à leur fiche détaillée.
6. Éviter les requêtes répétées lors de l'affichage d'une liste et garder les données après
   redémarrage de l'application.

### Votre rôle

Vous intervenez comme développeur ou développeuse chargé(e) de faire évoluer le modèle de
données et les pages du catalogue. Les données déjà présentes doivent être conservées lors de
l'évolution de la base.

### Première phase — Présenter et expliquer

Présentez les changements envisagés pour :

- les modèles concernés et leurs relations ;
- le schéma de la base et la manière de faire évoluer les données existantes ;
- la récupération des nouveautés et des informations d'auteur ;
- la vue qui présente la liste des ouvrages ;
- la persistance des données et la limitation des requêtes inutiles.

Expliquez comment l'application se comportera lorsqu'un ouvrage ne possède pas encore toutes les
informations facultatives.

### Deuxième phase — Réaliser, tester et livrer

Après validation de votre proposition :

- réalisez les changements nécessaires dans les modèles, la base et l'interface ;
- testez l'affichage avec des données comprenant plusieurs auteurs et des ouvrages non mis en
  avant ;
- vérifiez la persistance après rechargement ;
- exécutez les contrôles du projet, puis préparez et publiez les modifications sur
  l'environnement prévu.

---

## Fiche 3 — Gestion des auteurs
### Après la séance 3 — Espace de gestion, formulaires et validation

> **De :** Mme Lefèvre, responsable de la médiathèque BiblioTech  
> **À :** Vous, développeur ou développeuse chargé(e) de l'espace de gestion  
> **Objet :** Créer et tenir à jour les fiches des auteurs

### Situation professionnelle

Les bibliothécaires saisissent les nouveautés dans l'espace de gestion. Les informations sur les
auteurs doivent également être tenues à jour, mais certaines données ne sont accessibles qu'aux
administrateurs. La médiathèque veut éviter les fiches incomplètes ou incohérentes.

### Besoin exprimé

1. Ajouter, dans l'espace réservé aux administrateurs, une page qui liste les auteurs et leurs
   principales informations.
2. Permettre aux administrateurs d'ajouter un auteur et de modifier une fiche existante.
3. Rendre obligatoires le nom et la nationalité de l'auteur.
4. Valider les autres informations saisies selon leur nature : format, longueur et cohérence des
   dates.
5. Afficher les erreurs de validation clairement et conserver les valeurs déjà saisies lorsque le
   formulaire doit être corrigé.
6. Ne pas exposer aux bibliothécaires les informations réservées à l'administration ; ceux-ci
   doivent néanmoins pouvoir utiliser les auteurs nécessaires à la saisie des nouveautés.

### Votre rôle

Vous intervenez comme développeur ou développeuse chargé(e) de concevoir l'interface de gestion
des auteurs. Vous distinguez les opérations réservées aux administrateurs des informations
utilisées par les bibliothécaires.

### Première phase — Présenter et expliquer

Présentez les changements envisagés pour :

- les routes de gestion des auteurs ;
- les actions du contrôleur pour lister, créer, enregistrer et modifier ;
- les formulaires Blade et les messages d'erreur ;
- les règles de validation des champs ;
- la séparation entre les données accessibles aux administrateurs et celles nécessaires aux
  bibliothécaires.

### Deuxième phase — Réaliser et vérifier

Après validation de votre proposition, mettez en œuvre les modifications. Testez au minimum la
création d'un auteur valide, le rejet d'un formulaire incomplet, la correction d'une fiche
existante et l'affichage des erreurs sans perte de saisie. Vérifiez que les données enregistrées
restent disponibles et publiez les modifications sur l'environnement prévu.
