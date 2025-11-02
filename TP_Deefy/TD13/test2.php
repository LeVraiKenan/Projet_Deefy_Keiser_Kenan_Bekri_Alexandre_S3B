<?php

use iutnc\deefy\repository\DeefyRepository;
use iutnc\deefy\audio\lists\Playlist;
use iutnc\deefy\audio\tracks\AudioTrack;

require_once 'src/classes/repository/DeefyRepository.php';
require_once 'src/classes/audio/lists/AudioList.php';
require_once 'src/classes/audio/lists/Playlist.php';
require_once 'src/classes/audio/tracks/AudioTrack.php';

DeefyRepository::setConfig('db.config.ini');

$repo = DeefyRepository::getInstance();

echo "<h2>Playlists existantes :</h2><ul>";
$playlists = $repo->findAllPlaylists();
foreach ($playlists as $pl) {
    echo "<li>ID {$pl->id} — {$pl->getName()}</li>";
}
echo "</ul>";

echo "<h2>Pistes existantes :</h2><ul>";
$tracks = $repo->findAllTracks();
foreach ($tracks as $tr) {
    echo "<li>ID {$tr->id} — {$tr->getTitle()} ({$tr->getArtist()})</li>";
}
echo "</ul>";

$newPlaylist = new Playlist("Playlist test2");
$repo->savePlaylist($newPlaylist);
echo "<p>Playlist créée : {$newPlaylist->getName()} (ID {$newPlaylist->id})</p>";

$newTrack = new AudioTrack("Test Track", "test_track.mp3");
$newTrack->setDuree(180);
$newTrack->setGenre("rock");
$newTrack->setArtist("Test Artist");
$repo->saveTrack($newTrack);
echo "<p>Piste créée : {$newTrack->getTitle()} (ID {$newTrack->id})</p>";

// 4. Ajouter la piste à la playlist
$repo->addTrackToPlaylist($newTrack->id, $newPlaylist->id, 1);
echo "<p>Piste ajoutée à la playlist {$newPlaylist->getName()} en position 1</p>";