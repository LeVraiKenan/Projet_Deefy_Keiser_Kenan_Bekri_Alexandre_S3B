<?php

require_once '../TD5/src/classes/audio/tracks/AlbumTrack.php';
use iutnc\deefy\audio\tracks\AlbumTrack;

if (!isset($_COOKIE["track"])) {
    $track = new AlbumTrack("Musique", "Inconnu", "Album", 2);
    $serialized = serialize($track);
    setcookie("track", $serialized, time() + 3600);
    echo "Track créé et stocké dans le cookie.";
} else {
    $track = unserialize($_COOKIE["track"]);
    echo "Titre : " . $track->title . "<br>";
    echo "Nom Fichier : " . $track->nomFichier;
}
?>