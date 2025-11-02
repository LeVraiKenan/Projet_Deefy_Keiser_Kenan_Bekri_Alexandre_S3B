<?php
require_once 'AlbumTrack.php';

$piste1 = new AlbumTrack('Track 1', 'track1.mp3', 'Album 1', 1);

$piste2 = new AlbumTrack('Track 2', 'track2.mp3', 'Album 1', 2);

echo $piste1->title;
echo "</br>";
print $piste1->NomFichier;
echo "</br>";
printf($piste1->album);
echo "</br>";

echo $piste2->title;
echo "</br>";
print $piste2->NomFichier;
echo "</br>";
printf($piste2->album);
echo "</br>";

echo $piste1->__toString();
echo "</br>";
echo $piste1;
echo "</br>";
print_r($piste1);
echo "</br>";
var_dump($piste1);