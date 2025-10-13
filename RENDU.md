# Sécurisation de l’application *« Bibliothèque »*
## Authentification 48h

Mise en oeuvre du maintien d’une authentification inférieure à 48h.

Modification du config/packages/framework.yaml

<img width="801" height="285" alt="image" src="https://github.com/user-attachments/assets/1994d6e7-4502-467f-be6f-960e36f6a1c9" />

## *Cookie* du mode affichage

La présence du cookie (mode d’affichage « clair » ou «sombre »).

<img width="1243" height="402" alt="image" src="https://github.com/user-attachments/assets/9d0c5917-05d2-4198-9057-60b1e1467f7f" />

<img width="1247" height="411" alt="image" src="https://github.com/user-attachments/assets/f5ec7412-dc2d-4a8c-bffc-f6906e0b1c7d" />

## Protection CSRF

La protection contre les attaques CSRF.

Modification du config/packages/framework.yaml

<img width="368" height="97" alt="image" src="https://github.com/user-attachments/assets/deab7c8a-c3cc-4cfd-85ce-7b4f55aef586" />

## Vulnérabilités des dépendances

Explication sur la solution trouvée pour tester les vulnérabilités potentielles des dépendances :

Commande : composer audit

Résultat : liste d’avertissements / CVE avec la version vulnérable et recommandations 

<img width="1066" height="321" alt="image" src="https://github.com/user-attachments/assets/73f9e271-cc45-4afe-8d89-9e9688684357" />

## Difficultés rencontrées et solutions

Pour la mise en œuvre de la validation de l’intégralité des entrées sur les entités, j’avais les messages d’erreur JavaScript et non ceux créés sur les entités.

Il faut donc ajouter le 'novalidate' dans le src/Form/UserType.php

<img width="681" height="252" alt="image" src="https://github.com/user-attachments/assets/089249d4-b726-4140-94bb-ba53363ef32f" />


## Bilan des acquis

Bilan des acquis, du point de vue du framework Symfony :

  -Architecture MVC
  
  -Modèle de données et ORM (configuration de la Bdd, propriétés, accesseurs modifieurs)
  
  -Manipulation des données CRUD
  
  -Templates (twig)
  
  -Gestion des formulaires
  
  -Authentification et autorisations

Bilan des acquis, du point de vue de la sécurité des applications Web :

  -Validation de l’intégralité des entrées
  
  -Authentification et autorisations
  
  -Stratégie de sécurité du contenu (CSP)
  
  -Personnalisation des pages d'erreurs pour les codes de statut de réponse HTTP (401 : Utilisateur non authentifié / 403 : Accès refusé / 404 : Ressource non trouvée / 405 : Méthode non autorisée.
  
  -Mise en place d'un cookie simulant la sauvegarde du choix d’un mode d’affichage (clair/sombre)
  
  -Mécanisme de protection contre les attaques CSRF
  
  -Trouver une solution permettant de tester les vulnérabilités potentielles

  -Critères sur le choix du mot de passe assurant la robustesse de ce dernier

## Remarques complémentaires

BONUS : Mettre en oeuvre des critères sur le choix du mot de passe assurant la robustesse de ce dernier :

Dans src/Form/UserType.php mise en place des Assert

Le mot de passe est obligatoire.

Il doit contenir au moins 8 caractères + au moins une lettre majuscule + au moins une lettre minuscule + au moins un chiffre + au moins un caractère spécial 

<img width="602" height="442" alt="image" src="https://github.com/user-attachments/assets/efcc0c75-e1c5-434b-998a-4012ad86055b" />




