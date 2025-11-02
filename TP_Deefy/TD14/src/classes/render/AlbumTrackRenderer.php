<?php

namespace iutnc\deefy\render;

use iutnc\deefy\audio\tracks\AlbumTrack;
use iutnc\deefy\audio\tracks\AudioTrack;
use iutnc\deefy\render\AudioTrackRenderer;

class AlbumTrackRenderer extends AudioTrackRenderer {

    public AudioTrack $track;

    public function __construct(AlbumTrack $track) {
        $this->track = $track;
    }
}