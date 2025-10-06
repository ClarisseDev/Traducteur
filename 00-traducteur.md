## DWWM2024-11
## Objectif
- Rappel de Php Procédural, mini-projet
- séparer les composants (css, html, bibliothèque php, main php, fichier de test php, ...)

## Enoncé

Créer un programme permettant de traduire quelques mots français vers de l'anglais et inversement.

## Consignes

-1/ PHTML pour faire la vue
Au lieu de faire la vue en php on peut utiliser une extension: .phtml (c'est reconnu)
C'est le "template" du programme.
Il suffit ensuite de l'inclure (include) dans le controleur php.


Dans l'en-tête du template :

- Ajouter un titre au programme : "Traducteur Anglais - Français".

Dans la partie principale du template :

- Si le programme a démarré il n'y a pas de résultat, il faut donc afficher un formulaire pour configurer le programme, sinon il faut afficher le résultat en question.

Dans le formulaire de configuration :

- Ajouter un champ de saisie texte pour le mot (*name : word*).
- Ajouter une liste déroulante pour le sens de traduction (*name : direction*), avec deux options "français vers anglais" (*value : toEnglish*) et "anglais vers français" (*value : toFrench*).
- Ajouter un bouton de soumission du formulaire pour traduire le mot saisi.
- Le formulaire déclenche une requête *HTTP POST* vers le programme *PHP*.

-2/ PHP
C'est le contrôleur central de l'application, il a besoin de la bibliothèque (calcul de traduction), de la vue (phtml) qui elle inclue la css
- Dans la bibliothèque, créer une fonction *translate()* recevant le mot et le sens de traduction en argument et construire le code de traduction à l'intérieur, le résultat est renvoyé au code appelant (le code principal).
- Dans le code principal il faut récupérer les données du formulaire et appeler correctement la fonction *translate()* puis afficher le template *PHTML*.

- Remarques

- Utiliser systématiquement la syntaxte alternative *PHP* dans les templates *PHTML*, en refermant la balise *PHP* chaque fois en bout de ligne.
- On doit pouvoir saisir le mot en majuscules comme en minuscules.
- On doit gérer le cas où le mot demandé est inconnu.
- Il n'y a qu'une seule variable contenant l'ensemble du dictionnaire, comment le construire ?
- nota1:
/*
 * Récupération des informations dans un formulaire.
 *
 *
 * PHP fournit une variable $_POST qui permet de lire les données d'un formulaire :
 *
 * Exemple HTML :
 * <form action="codePhp.php" method="POST">
 * <input type="text" name="nom">
 * <select name="age">
 *   <option value="20">Vingt ans</option>
 *   <option value="30">Trente ans</option>
 * </select>
 * ... </form>
 * $_POST['nom'] vaudra le champ de formulaire ayant pour attribut HTML name 'nom'.
 * $_POST['age'] vaudra l'option sélectionnée (20 ou 30) dans le champ de formulaire
 *               ayant pour attribut HTML 'age'.
 */
 - nota2:
     // tableau php:
     $fruits = ['orange', 'banane', ...];
     // création d'un dictionnaire en php:
    $dictionary =
    [
        'cat'    => 'chat',
...];