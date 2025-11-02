<?php

#les changements liées au \n ne s'affiche qu'en terminal puisque pour revenir à la ligne sur le navigateur, il faudrait envoyé une balise html équivalente au navigateur pour que celui ci prenne en compte les changements
#Inversement, la balise strong étant une balise html, le navigateur va lui la prendre en compte tandis que dans le terminal, cette balise sera interprété en tant que chaîne de caractère

$v1 = 42;
$v2 = 73;

echo "<!DOCTYPE html>" ;
echo "<html><head>" ;
echo "<h1><strong>Allo le monde ?</strong></h1>\n" ;
echo "</head><body>" ;
print "<h3> a l'eau, limande ?\n</h3>";

$uneVariable = "<h2>menthe";

print $uneVariable . "Halo  \n</h2>" ;

print ($v1 + $v2) . ", " . ($v1 - $v2) . "</br>\n" ;

print "$v1 : " .gettype($v1) . "</br>\n" ;
print "$v2 : " .gettype($v2) . "</br>\n" ;

$v1 = "442";
echo "$v1 : " . gettype($v1) . "<br>\n";

#php cast automatiquement "442" en entier
echo ($v1 + $v2) . "<br>\n";

$var1 = 1337;
$var2 = 01337;
$var3 = 0x1337;
$var4 = 3.14159;
$var5 = "yopyop";
$var6 = 'yepyep';
$var7 = true;
$var8 = false;

echo "La variable var1 est de type : " . gettype($var1) . " et a pour valeur : " . $var1 . "<br>\n";
echo "La variable var2 est de type : " . gettype($var2) . " et a pour valeur : " . $var2 . "<br>\n";
echo "La variable var3 est de type : " . gettype($var3) . " et a pour valeur : " . $var3 . "<br>\n";
echo "La variable var4 est de type : " . gettype($var4) . " et a pour valeur : " . $var4 . "<br>\n";
echo "La variable var5 est de type : " . gettype($var5) . " et a pour valeur : " . $var5 . "<br>\n";
echo "La variable var6 est de type : " . gettype($var6) . " et a pour valeur : " . $var6 . "<br>\n";
echo "La variable var7 est de type : " . gettype($var7) . " et a pour valeur : " . var_export($var7, true) . "<br>\n";
echo "La variable var8 est de type : " . gettype($var8) . " et a pour valeur : " . var_export($var8, true) . "<br>\n";

echo "variable v1 : $v1</br>\n" ;
echo 'variable v2 : $v2</br>';

$v1 = 42;
printf("\nla variable \$v1 vaut %d<br>", $v1, "<br>");
printf("\nla variable \"\$v2\" vaut %d<br>", $v2, "<br>");

print "\ncéfini";
echo "</body></html>" ;