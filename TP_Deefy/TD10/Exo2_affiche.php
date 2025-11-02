<?php
session_start();

if (!isset($_SESSION['fibo'])) {
    echo "La suite n'est pas initialisée.";
    exit;
}

echo "Suite de Fibonacci :<br>";
foreach ($_SESSION['fibo'] as $val) {
    echo $val . " ";
}
?>