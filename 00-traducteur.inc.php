<?php

function translate($word, $direction)
{
    $dictionary = 
    [
        'car' => 'voiture',  
        'house' => 'maison',  
        'book' => 'livre',  
        'computer' => 'ordinateur',  
        'phone' => 'téléphone',  
        'tree' => 'arbre',  
        'chair' => 'chaise',  
        'door' => 'porte',  
        'flower' => 'fleur',  
        'cat' => 'chat',  
        'window' => 'fenêtre'
    ];

    switch($direction)
    {
        case 'toFrench' : 
            if(array_key_exists($word, $dictionary) == true)
            {
                $translateWord = $dictionary[$word];


                $message = "Le mot '$word' se traduit par '$translateWord' .";
            }
            else
            {
                $message = "Le mot '$word' n'existe pas dans le dictionnaire.";
            }
            break;

        case 'toEnglish': 
            $reverseDictionary = array_flip($dictionary);
            if(array_key_exists($word, $reverseDictionary))
            {
                $translateWord = $reverseDictionary[$word];
                $message = "Le mot '$word' se traduit par '$translateWord'.";
            }
            else
            {
                $message = "Le mot '$word' n'existe pas dans le dictionnaire.";
            }
            break;

        default:
            $message = "La direction '$direction' n'est pas valide. Utilisez 'toFrench' ou 'toEnglish'.";
            break;
    }
    return $message;
}


?>