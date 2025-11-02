<?php

use iutnc\deefy\audio\lists\Playlist;

require_once '../../TD5/src/classes/audio/lists/Playlist.php';

session_start();

$_SESSION['playlist'] = new Playlist();

echo "Playlist initialisée et stockée en session.";
?>