<?php
require_once 'AlbumTrack.php';
require_once 'AlbumTrackRenderer.php';
require_once 'AudioTrack.php';
require_once 'AudioTrackRenderer.php';

$piste1 = new AlbumTrack('Track 1', 'track1.mp3', 'Album 1', 1);

$renderer = new AlbumTrackRenderer($piste1);

echo $renderer->render(2);