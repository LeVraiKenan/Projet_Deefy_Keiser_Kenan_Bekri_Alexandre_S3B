<?php
ob_start();
/* Erreur si mis après un echo mais si on met un ob_start(); avant on évite le warning */
header("xxx-headerTD8: valeurTest"); // a éviter après echo sans ob_start()

/* Le code ne change pas et n'est pas pris en compte si mis après echo puisque'en php les headers doivent être envoyé avant tout affichage */
http_response_code(201); // a éviter après echo

/*
 * Si la désactivation de la temporisation de sortie ne fonctionne pas avec le .htaccess 
 * fourni, il est possible de forcer l'envoi les données du tampon de sortie et d'éteindre 
 * la temporisation de sortie avec la fonction ob_end_flush() au début du script.
 */

/* L'éxecution dans le terminal ne donne pas le même résultat, il n'y a pas de headers http ni de méthode, pas de requête réel */

echo $_SERVER['REQUEST_METHOD'] . ' ' . $_SERVER['REQUEST_URI'] . ' ' . $_SERVER['SERVER_PROTOCOL'] . "\n";

$headers = getallheaders();
foreach ($headers as $name => $value) {
    echo $name . ': ' . $value . "\n";
}

echo "\n--- POST DATA ---\n";
var_dump($_POST);

