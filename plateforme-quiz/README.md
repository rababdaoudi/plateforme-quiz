À propos du projet
Application web pour créer, gérer et passer des quiz pédagogiques en ligne.

Installation en 5 étapes:
1. Préparer votre ordinateur
Installez XAMPP (Windows) ou MAMP (Mac)
Lancez le logiciel et démarrez Apache et MySQL
2. Placer les fichiers
Téléchargez tous les fichiers du projet
Copiez-les dans : C:\xampp\htdocs\plateforme-quiz\
3. Créer la base de données
Ouvrez : http://localhost/phpmyadmin
Créez une base nommée : plateforme_quiz
Importez le fichier db.sql (fourni)
4. Configuration rapide
Créez le fichier config/db.php
5. Lancer l'application
Allez sur : http://localhost/plateforme-quiz/
C'est prêt !

👤 Comptes de test (pré-créés)
Administrateur (accès total)
Email : admine1@gmail.com
Mot de passe : 12345678
Peut : Tout voir et tout gérer
******************************
Enseignants (créer des quiz...)
Email : ra_daoudi@etu.enset-media.ac.ma
Mot de passe : 12345678
Peut : Créer quiz publics/privés ...
*******************************
Élèves (passer des quiz...)
Élève a passé le paiement (accès complet)
   Email : rababdaoudi2003@gmail.com
   Mot de passe : vtlbb9255
   Voit : Quiz publics + privés
Élève Normaux (accès limité)
   Email : safaehbb3@gmail.com
   Mot de passe : 12345678
   Voit : Quiz publics seulement


🧪 Tests rapides à réaliser
Test 1 : Connexion administrateur
Connectez-vous : admine1@gmail.com
Vérifiez le tableau de bord
Résultat attendu : Vue complète de toute la plateforme
*******************************************************
Test 2 : Création de quiz (enseignant)
Connectez-vous : ra_daoudi@etu.enset-media.ac.ma
Créez un quiz "public"
Créez un quiz "privé"
Résultat : Deux quiz créés avec visibilités différentes
********************************************************
Test 3 : Accès aux quiz (élèves)
Élève a passé le paiement : Voit les 2 quiz 
Élève Normal (eleve2) : Voit seulement le quiz public 
********************************************************
Test 4 : Certificat PDF
Passez un quiz avec n'importe quel élève
Téléchargez le certificat
Résultat : PDF généré avec nom et score


Pages principales:
Accueil : http://localhost/plateforme-quiz/
Tableau admin : http://localhost/plateforme-quiz/dashboard.php
Quiz enseignants : http://localhost/plateforme-quiz/teacher-quizzes.php
Quiz élèves : http://localhost/plateforme-quiz/student-dashboard.php
Connexion : http://localhost/plateforme-quiz/auth/login.php


📊 Points clés à présenter
Architecture à 3 niveaux :
   Administrateur (vue complète)
   Enseignants (vue limitée à leurs classes)
   Élèves (vue limitée à leurs résultats)

Différence d'accès :
   Quiz public : Visible par tous les élèves
   Quiz privé : Visible seulement par élèves Premium


✅ Validation du projet
Pour valider que tout fonctionne :
Vérifier l'installation : Site accessible via http://localhost/plateforme-quiz/
Tester les connexions : Tous les comptes fonctionnent
Vérifier les accès : Différence entre élèves Premium/Normal
Tester les certificats : Génération de PDF
Vérifier l'export : Données exportables en Excel


GITHUB DU PROJET
    Lien de votre projet :
        https://github.com/rababdaoudi/plateforme-quiz
