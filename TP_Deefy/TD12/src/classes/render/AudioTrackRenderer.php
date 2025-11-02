<?php

namespace iutnc\deefy\render;

use iutnc\deefy\audio\tracks\AudioTrack;

class AudioTrackRenderer implements Renderer {

    public AudioTrack $track;

    public function __construct(AudioTrack $track) {
        $this->track = $track;
    }

    public function render(int $selector): String {
        switch ($selector) {
            case self::COMPACT:
                return '<div class="track-compact">'.$this->track->getTitle().'<audio controls src="'.$this->track->getNomFichier().'"></audio></div>';
                break;
            case self::LONG:
                return '<div class="track-long"><h2>'.$this->track->getTitle().'</h2><audio controls src="'.$this->track->getNomFichier().'" style="width:100%"></audio>';
                break;
            default:
                return '<div class="track-compact">'.$this->track->getTitle().'<audio controls src="'.$this->track->getNomFichier().'"></audio></div>';
        }
    }
}