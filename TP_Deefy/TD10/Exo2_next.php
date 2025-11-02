<?php
session_start();

if (!isset($_SESSION['fibo']) || count($_SESSION['fibo']) < 2) {
    echo "La suite n'est pas initialisée.";
    exit;
}

$fibo = $_SESSION['fibo'];
$next = $fibo[count($fibo) - 1] + $fibo[count($fibo) - 2];
$_SESSION['fibo'][] = $next;

echo "Valeur courante : " . $next;
?>