<?php
session_start();

$val = isset($_GET['val']) ? intval($_GET['val']) : 1;

if (isset($_SESSION['sess_counter'])) {
    $_SESSION['sess_counter'] += $val;
} else {
    $_SESSION['sess_counter'] = $val;
}

echo "Valeur actuelle de sess_counter : " . $_SESSION['sess_counter'];
?>