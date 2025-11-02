<?php
if (isset($_COOKIE["chocolat"])) {
    echo "Valeur du cookie : " . $_COOKIE["chocolat"];
} else {
    setcookie("chocolat", "noir", time() + 2 * 3600, "/"); //"/" pour le rendre accessible dans les autres repertoires
    echo "Création du cookie 'chocolat'.";
}
?>