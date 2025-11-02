<?php
require_once 'Renderer.php';

class AudioTrackRenderer implements Renderer {

    public AudioTrack $track;

    public function render(int $selector): String {
        switch ($selector) {
            case self::COMPACT:
                return '<div class="track-compact">'.$this->track->title.'<audio controls src="'.$this->track->NomFichier.'"></audio></div>';
                break;
            case self::LONG:
                return '<div class="track-long"><h2>'.$this->track->title.'</h2><audio controls src="'.$this->track->NomFichier.'" style="width:100%"></audio>';
                break;
            default:
                return '<div class="track-compact">'.$this->track->title.'<audio controls src="'.$this->track->NomFichier.'"></audio></div>';
        }
    }
}