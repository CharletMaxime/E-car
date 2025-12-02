### Projet E-CAR réalisé au semestre 3

#### Description du projet
E-CAR est un logiciel de suivi d'avancement pour les apprentis à la conduite. Il permet de suivre en temps réel la progression des compétences des élèves conducteurs en enregistrant leurs performances lors des leçons pratiques. Le système offre :
- Une vue détaillée des compétences maîtrisées et des domaines à améliorer.
- Une personnalisation de l'apprentissage pour répondre aux besoins spécifiques de chaque élève.
- Une facilitation de la communication entre les instructeurs et les apprentis.

---

#### Équipe du projet
- **Corentin LEGRAND**
- **Maxime CHARLET**
- **Mathis DE SOUSA**
- **Maxence TEIXEIRA**

---

#### Liens importants
- **GitHub** : [Lien vers le dépôt GitHub](https://github.com/dept-info-iut-dijon/S3_B1_Papers-Please)
- **Application déployée** : [Lien vers l'application](http://grp-550.iq.iut21.u-bourgogne.fr/S3_B1_Papers-Please/index.php?action=login) *(nécessite le VPN de l'IUT)*

---

### Planification des sprints

#### **Sprint 1**
**Objectif** : Implémentation de l'EPIC 1 (Suivi des compétences)
- Création des pages web "Profil" et "Leçon".
- Mise en place de la base de données.
- Développement du DAO et des fonctionnalités métier pour la gestion des leçons.

**À la fin du sprint** :
- La section "Historique des leçons" sera disponible sur la page profil et la page leçon.
- Fonctionnalités incluses : évaluation des compétences et ajout de commentaires.

**Non garanti** : Gestion des accès en fonction du mode de connexion (Admin, Apprenti, Moniteur).

---

#### **Sprint 2**
**Objectif** : Implémentation de l'EPIC 2 (Planification des leçons de conduite)
- Création du module emploi du temps sur la page profil.
- Ajout des tables liées à l'emploi du temps dans la base de données.
- Développement des DAO et des fonctionnalités métier pour gérer l'emploi du temps.
- Correction des commentaires du sprint 1 pour les transformer en un système de chat.

**À la fin du sprint** :
- La section "Emploi du temps" permettra d'afficher les leçons prévues et les rapports de conduite.

**Non garanti** : Gestion des accès en fonction de l'ID utilisateur et implémentation d'un système de notification.

---

#### **Sprint 3**
**Objectif** : Implémentation des EPIC 3, 4 et 5 :
- Module de statistiques.
- Fonctionnalités de connexion.
- Internationalisation du site.
- Thème sombre.

**À la fin du sprint** :
- Le site sera pleinement fonctionnel et opérationnel.

**Non garanti** :
- Refactorisation du système de notifications.
- Système de récupération de comptes par email.
- Page bonus d'erreur 404.
- Fichier de configuration pour la personnalisation par l'administrateur.

---

### Installation et Utilisation

Pour installer et utiliser E-CAR, veuillez vous référer au guide d'installation et de maintenance détaillé ici :  
[**Guide d'installation, maintenance et utilisation**](https://scribehow.com/page/Guide_dutilisation_de_lapplication_E-car__RUYkI-D4TzGTkJczlx-v7A?referrer=workspace)

Ce guide contient :
- Les prérequis nécessaires.
- Les étapes d'installation de l'application sur un environnement local ou distant.
- La maintenance et les mises à jour.
- Un guide utilisateur pour chaque rôle (Apprenti, Moniteur, Administrateur).


© Tous droits réservés pour l'IUT de Dijon et l'équipe Papers Please
