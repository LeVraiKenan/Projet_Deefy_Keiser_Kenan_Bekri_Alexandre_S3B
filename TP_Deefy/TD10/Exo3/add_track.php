<?php

use iutnc\deefy\audio\lists\Playlist;
use iutnc\deefy\audio\tracks\AudioTrack;

require_once '../../TD5/src/classes/audio/lists/Playlist.php';
require_once '../../TD5/src/classes/audio/tracks/AudioTrack.php';

session_start();

if (!isset($_SESSION['playlist']) || !($_SESSION['playlist'] instanceof Playlist)) {
    echo "Playlist non initialisée.";
    exit;
}

$title = $_GET['title'] ?? 'Titre inconnu';
$file = $_GET['file'] ?? 'fichier.mp3';
$artist = $_GET['artist'] ?? 'Artiste inconnu';
$genre = $_GET['genre'] ?? 'Genre inconnu';
$duree = isset($_GET['duree']) ? intval($_GET['duree']) : 180;

$track = new AudioTrack($title, $file);
$track->setArtist($artist);
$track->setGenre($genre);
$track->setDuree($duree);

$trackArray = [
    'title' => $track->getTitle(),
    'artist' => $artist,
    'genre' => $genre,
    'duration' => $duree,
    'file' => $track->getNomFichier()
];

$_SESSION['playlist']->addTrack($trackArray);

echo "Piste ajoutée : $title - $artist ($duree sec)";
?>