<?php

namespace iutnc\deefy\render;

use iutnc\deefy\audio\tracks\AudioTrack;

class AudioTrackRenderer implements Renderer {

    public AudioTrack $track;

    public function __construct(AudioTrack $track) {
        $this->track = $track;
    }

    public function render(int $selector): string {
        $title = htmlspecialchars($this->track->getTitle());
        $artist = htmlspecialchars($this->track->getArtist());
        $file = htmlspecialchars($this->track->getNomFichier());

        $cover = htmlspecialchars($this->track->getcoverFile());

        switch ($selector) {
            case self::LONG:
                return <<<HTML
                <div class="track-long">
                    <img src="{$cover}" alt="cover" class="track-cover">
                    <h2>{$title}</h2>
                    <p>{$artist}</p>
                    <audio controls src="{$file}" style="width:100%"></audio>
                </div>
                HTML;

            case self::COMPACT:
            default:
                return <<<HTML
                <div class="track-compact">
                    <strong>{$title}</strong>
                    <audio controls src="{$file}"></audio>
                </div>
                HTML;
        }
    }
}