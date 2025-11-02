<?php

class PodcastRenderer extends AudioTrackRenderer {

    public AudioTrack $track;

    public function __construct(PodcastTrack $track) {
        $this->track = $track;
    }
}