<?php
require_once 'AudioTrackRenderer.php';

class AlbumTrackRenderer extends AudioTrackRenderer {

    public AudioTrack $track;

    public function __construct(AlbumTrack $track) {
        $this->track = $track;
    }
}