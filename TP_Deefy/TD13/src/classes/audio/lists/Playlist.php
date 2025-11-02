<?php

namespace iutnc\deefy\audio\lists;

require_once __DIR__ . '/AudioList.php';

use iutnc\deefy\audio\tracks\AudioTrack;
use iutnc\deefy\audio\lists\AudioList;

class Playlist extends AudioList {

    public int $id = 0;

    public function __construct(string $name) {
        parent::__construct($name);
    }

    public function addTrack(AudioTrack $track): void {
        if (!in_array($track, $this->tracks, true)) {
            parent::addTrack($track);
            $this->nbTracks++;
            $this->totalDuree += $track->getDuree();
        }
    }

    public function removeTrack(int $index): void {
        if (isset($this->tracks[$index])) {
            $this->totalDuree -= $this->tracks[$index]->getDuree();
            array_splice($this->tracks, $index, 1);
            $this->nbTracks--;
        }
    }

    public function addTracks(array $tracks): void {
        foreach ($tracks as $track) {
            if ($track instanceof AudioTrack) {
                $this->addTrack($track);
            }
        }
    }

    public function getTrackCount(): int {
        return $this->nbTracks;
    }

    public function getTotalDuration(): int {
        return $this->totalDuree;
    }

    public function getTracks(): array {
        return $this->tracks;
    }

    public function getName(): string {
        return $this->name;
    }
}