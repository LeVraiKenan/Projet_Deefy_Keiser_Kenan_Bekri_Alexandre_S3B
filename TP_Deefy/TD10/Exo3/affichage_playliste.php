<?php

use iutnc\deefy\audio\lists\Playlist;

require_once '../../TD5/src/classes/audio/lists/Playlist.php';

session_start();

if (!isset($_SESSION['playlist']) || !($_SESSION['playlist'] instanceof Playlist)) {
    echo "Playlist vide ou non initialisée.";
    exit;
}

$playlist = $_SESSION['playlist'];
$tracks = $playlist->getTracks();

echo "<h2>Playlist actuelle</h2>";
echo "<ul>";
foreach ($tracks as $index => $track) {
    echo "<li>" . htmlspecialchars($track['title']) . " - " . htmlspecialchars($track['artist']) . " (" . $track['duration'] . " sec)</li>";
}
echo "</ul>";

echo "<p>Total de pistes : " . $playlist->getTrackCount() . "</p>";
echo "<pDurée totale : " . $playlist->getTotalDuration() . " sec</p>";
// exemple d'appel exo 3 : http://localhost/td10/exo3/add_track.php?title=Imagine&artist=John%20Lennon&genre=Rock&duree=183&file=imagine.mp3
?>

