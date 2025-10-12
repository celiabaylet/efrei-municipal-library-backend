1. Mettre en oeuvre la validation de l’intégralité des entrées sur les entités Book et User :
○ Au niveau des entités.
○ Au niveau des méthodes des contrôleurs correspondantes.
○ Côté front, au niveau du formulaire de création d’un livre (en incluant des
messages d’erreurs adaptés à un utilisateur final).
2. Implémenter le contrôle d’accès (voir fiche de TP n°07 - Authentification et
autorisations).
3. Faire en sorte qu’un utilisateur authentifié ne puisse pas rester connecté plus de 48h.
4. Implémenter la stratégie de sécurité du contenu (CSP) suivante : « Toutes les
ressources (images, polices, styles, etc.) peuvent être chargées uniquement depuis la
même origine, et les scripts JavaScript peuvent être chargés soit depuis la même origine,
soit depuis l’origine https://trusted.cdn.com »
5. Personnaliser les pages d’erreurs pour les codes de statut de réponse HTTP suivants :
○ 401 : Utilisateur non authentifié.
○ 403 : Accès refusé.
○ 404 : Ressource non trouvée.
○ 405 : Méthode non autorisée.
6. Mettre en place un cookie simulant 1 la sauvegarde du choix d’un mode d’affichage «
clair » ou « sombre ».
7. Vérifier que le mécanisme de protection contre les attaques CSRF est fonctionnel.
8. Trouver une solution permettant de tester les vulnérabilités potentielles des
dépendances installées via composer.
9. Compléter le modèle de fichier RENDU.md avec les éléments suivants :
○ Un screenshot de la mise en oeuvre du maintien d’une authentification inférieure
à 48h.
○ Un screenshot illustrant la présence du cookie (mode d’affichage « clair » ou «
sombre »).
○ Un screenshot illustrant la protection contre les attaques CSRF.
○ Une explication sur la solution trouvée pour tester les vulnérabilités potentielles
des dépendances.
○ Les difficultés rencontrées et solutions adoptées.
○ Un bilan des acquis, du point de vue de la sécurité des applications Web ainsi
que du framework Symfony.
10. BONUS : Mettre en oeuvre des critères sur le choix du mot de passe assurant la
robustesse de ce dernier.

1 Le mode d’affichage n’est pas à implémenter. Stocker simplement un cookie du type
myapp_dark_mode=true.
