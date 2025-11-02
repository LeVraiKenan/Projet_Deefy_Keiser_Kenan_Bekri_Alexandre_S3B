<?php

namespace iutnc\deefy\render;
use iutnc\deefy\audio\tracks\PodcastTrack;
use iutnc\deefy\audio\tracks\AudioTrack;
use iutnc\deefy\render\AudioTrackRenderer;

class PodcastRenderer extends AudioTrackRenderer {

    public AudioTrack $track;

    public function __construct(PodcastTrack $track) {
        $this->track = $track;
    }
}