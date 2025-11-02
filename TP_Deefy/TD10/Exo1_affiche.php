<?php
session_start();

if (isset($_SESSION['sess_counter'])) {
    echo "Valeur de sess_counter : " . $_SESSION['sess_counter'];
} else {
    echo "La variable de session 'sess_counter' n'existe pas.";
}
?>