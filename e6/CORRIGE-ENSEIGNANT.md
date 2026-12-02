# BTS SIO SLAM — BiblioTech
## Repères de correction E6 — document enseignant

> **Document réservé à l'enseignant.** Il propose des éléments attendus pour conduire l'échange ;
> il ne constitue pas un corrigé de code unique. Plusieurs solutions sont recevables si elles
> respectent le besoin, l'architecture et les contraintes de l'application.

---

## Fiche 1 — Vitrine des nouveautés

### Objet et rôle

- **Objet de la demande :** mettre les nouveautés en valeur sur le site.
- **Rôle du candidat :** développeur ou développeuse Laravel chargé(e) de faire évoluer une
  application existante.
- **Interlocutrice :** Mme Lefèvre, responsable de la médiathèque.

### Besoin à faire reformuler

Les usagers doivent pouvoir repérer les ouvrages récents depuis l'accueil ou le catalogue, ouvrir
une page dédiée et accéder aux fiches détaillées. La présentation attendue contient la couverture
si elle existe, le titre, l'auteur et l'année de publication.

### Éléments attendus à l'oral

- Repérage des routes existantes et proposition d'une route nommée pour la page dédiée.
- Réutilisation du contrôleur du catalogue ou création d'une action adaptée, sans logique métier
  dans la vue.
- Transmission des ouvrages à Blade, puis rendu cohérent avec le gabarit et les composants
  existants.
- Tri des ouvrages par date ou année de publication décroissante ; la sélection exacte de la
  « nouveauté » doit être explicitée si le besoin ne donne pas de durée.
- Couverture facultative traitée sans image cassée : image de remplacement ou absence de balise
  image, selon les conventions de l'application.
- Liens nommés vers les fiches existantes et vérification dans le navigateur.

### Critères de réalisation / recette

- La page dédiée répond à l'URL définie et présente les informations demandées.
- L'accueil affiche une sélection pertinente sans remplacer le catalogue.
- Une couverture absente ne dégrade pas la mise en page.
- Un lien depuis une nouveauté ouvre la bonne fiche ; un identifiant inconnu conserve le
  comportement 404 existant.
- Les données existantes et les pages du catalogue ne régressent pas.

### Ambiguïtés clarifiées pour l'exercice

Les passages illisibles ont été résolus de façon minimale : les nouveautés restent consultables
dans le catalogue et sont rendues repérables ; aucun filtre ou classement supplémentaire n'est
imposé. « Date de publication » désigne l'année déjà portée par les données du projet, sauf si
une date complète est explicitement demandée dans une version ultérieure du sujet.

---

## Fiche 2 — Données des nouveautés et liens avec les auteurs

### Objet et rôle

- **Objet de la demande :** fiabiliser les données affichées dans la vitrine.
- **Rôle du candidat :** développeur ou développeuse chargé(e) de faire évoluer le modèle de
  données, les relations Eloquent et l'interface.
- **Interlocutrice :** Mme Lefèvre, responsable de la médiathèque.

### Besoin à faire reformuler

Chaque livre doit pouvoir être identifié comme nouveauté, être lié à un enregistrement auteur
unique et être affiché avec les données utiles. L'évolution ne doit pas effacer les données déjà
enregistrées.

### Éléments attendus à l'oral

- Modèle de données : indicateur booléen de nouveauté, valeur par défaut non mise en avant, et
  relation livre-auteur de type « plusieurs livres pour un auteur ».
- Clé étrangère portée par le livre, contrainte référentielle et stratégie cohérente pour les
  livres existants.
- Migration réversible et non destructive ; reprise ou initialisation des données si le schéma
  existant l'exige.
- Relations Eloquent déclarées dans les deux sens et utilisées par les contrôleurs.
- Chargement anticipé de l'auteur lors de la récupération d'une liste pour éviter le problème
  N+1.
- Affichage robuste si une information facultative manque.
- Tests portant sur l'indicateur, la relation, l'affichage et la persistance ; contrôles du projet
  avant publication.

### Critères de réalisation / recette

- La migration conserve les ouvrages existants et peut être appliquée sur une base déjà peuplée.
- Les nouveautés et les autres ouvrages sont distingués de façon fiable.
- Le nom de l'auteur affiché provient de la relation, sans duplication de la même fiche auteur.
- Les requêtes nécessaires sont maîtrisées pour une liste ; l'auteur ne déclenche pas une
  requête par livre.
- Les tests de non-régression restent verts et les données restent présentes après rechargement.

### Ambiguïtés clarifiées pour l'exercice

« Champ permettant d'identifier les nouveautés » est interprété comme un booléen explicite
(nouveauté oui/non), et non comme une déduction automatique à partir de l'année. « Date de
publication » est alignée sur le champ `annee` déjà présent dans le projet ; ajouter une date
complète ne fait pas partie du périmètre de cette fiche.

---

## Fiche 3 — Gestion des auteurs

### Objet et rôle

- **Objet de la demande :** créer et tenir à jour les fiches des auteurs.
- **Rôle du candidat :** développeur ou développeuse chargé(e) de l'espace de gestion.
- **Interlocutrice :** Mme Lefèvre, responsable de la médiathèque.
- **Rôles métier :** l'administrateur gère les fiches ; le bibliothécaire utilise les informations
  nécessaires à la saisie des nouveautés sans accéder aux données réservées.

### Besoin à faire reformuler

L'administration doit pouvoir lister, créer et modifier les auteurs. Les données obligatoires et
les règles de validation doivent être visibles et compréhensibles. Les bibliothécaires disposent
uniquement des informations utiles à leur activité.

### Éléments attendus à l'oral

- Routes cohérentes et nommées pour les opérations de liste, création, enregistrement et
  modification ; distinction entre formulaire (GET) et traitement (POST/PUT).
- Contrôleur séparant récupération des données, validation et persistance.
- Formulaires Blade avec protection CSRF, `old()` pour conserver la saisie et erreurs affichées
  près des champs.
- Nom et nationalité obligatoires selon le libellé retenu ; validation des champs facultatifs
  selon leur type (texte, date, longueur).
- Affichage de la liste des auteurs avec les informations principales, sans exposer de champs
  administratifs aux bibliothécaires.
- Tests de validation, de persistance et des parcours de création et modification.

### Critères de réalisation / recette

- La liste est accessible dans l'espace prévu et comporte les informations principales.
- Un administrateur peut créer et modifier une fiche valide.
- Le nom ou la nationalité manquants empêchent l'enregistrement avec un message explicite.
- Une date invalide ou un champ au format incorrect est rejeté.
- En cas d'erreur, les valeurs saisies restent dans le formulaire.
- Les bibliothécaires ne voient pas les informations explicitement réservées à l'administration.

### Point de vigilance pédagogique

La protection réelle par rôle dépend des mécanismes d'authentification et d'autorisation étudiés
ultérieurement. Si cette fiche est évaluée strictement après la séance 3, évaluer la
compréhension de la séparation des accès et la conception des routes, sans exiger la mise en
œuvre d'un middleware de rôle non encore étudié. Si le dispositif de formation a déjà abordé ces
mécanismes, demander une démonstration effective des restrictions.

---

## Repères transversaux pour l'évaluation orale

Pour chaque fiche, le candidat devrait pouvoir :

1. reformuler le besoin et distinguer les acteurs et leurs droits ;
2. relier le besoin aux éléments existants de l'application ;
3. justifier les routes, les contrôleurs, les modèles et les vues concernés ;
4. proposer des tests observables, incluant au moins un cas nominal et un cas limite ;
5. expliquer la validation, la persistance et la mise à disposition de la modification.
