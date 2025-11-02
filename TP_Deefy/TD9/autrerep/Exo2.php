<?php
if (isset($_COOKIE["chocolat"])) {
    echo "Cookie accessible : " . $_COOKIE["chocolat"];
} else {
    echo "Cookie non accessible dans ce répertoire.";
}
?>