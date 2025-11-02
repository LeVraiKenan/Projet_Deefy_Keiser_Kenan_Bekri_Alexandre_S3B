<?php

#Exo1

declare(strict_types=1);
function estPlusGrand(int|float $a, int|float $b): int|float {
    if ($a>$b) return $a;
    return $b;
}

print  estPlusGrand(2,1);

#Exo2

function compte(int $max, int $div=2) {
    for($i = 0; $i <= $max; $i++) {
        echo "\n$i";
        if ($i%$div == 0 && $i != 0) echo " divisible par div";
    }
}

echo "\n";

print compte(10, 3);

#Exo3

function puissance(int $x, int $n): int {
    $r = $x;
    while($n > 1) {
        $r = $r * $x;
        $n = $n - 1;
    }
    return $r;
}

echo "\n";

print puissance(9, 2);

#Exo4

function totalExo(int $premier, int|float $deuxieme, int|float $troisieme): int|float|null {
    $result = null;
    switch($premier) {
        case 1 :
            $result = estPlusGrand($deuxieme, $troisieme);
            break;
        case 2 :
            if(is_int($deuxieme) && is_int($troisieme)) compte($deuxieme, $troisieme);
            else print "2) \n-type transmis : ".gettype($deuxieme)."\ntype attendu : int\n-type transmis : ".gettype($troisieme)."\ntype attendu : int";
            break;
        case 3 :
            if(is_int($deuxieme) && is_int($troisieme)) $result = puissance($deuxieme, $troisieme);
            else print "3) \n-type transmis : ".gettype($deuxieme)."\ntype attendu : int\n-type transmis : ".gettype($troisieme)."\ntype attendu : int";
            break;
    }
    return $result;
}

echo "\n";
print totalExo(1, 2, 3);
echo "\n";
print totalExo(2, 20.67, 6);
echo "\n";
print totalExo(3, 5, 2.0);