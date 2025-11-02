<?php
if (isset($_COOKIE["compteur"])) {
    $val = $_COOKIE["compteur"] + 1;
} else {
    $val = 1;
}
setcookie("compteur", $val, time() + 3600);
echo "Valeur du compteur : " . $val;
?>