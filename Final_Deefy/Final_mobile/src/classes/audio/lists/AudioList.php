<?php

namespace iutnc\deefy\audio\lists;

use iutnc\deefy\audio\tracks\AudioTrack;

class AudioList {
    protected string $name;
    protected int $nbTracks;
    protected int $totalDuree;
    protected array $tracks = [];

    public function __construct(string $name, array $tracks = []) {
        $this->name = $name;
        $this->tracks = $tracks;
        $this->nbTracks = count($tracks);
        $this->totalDuree = 0;

        foreach ($tracks as $track) {
            if ($track instanceof AudioTrack) {
                $this->totalDuree += $track->getDuree();
            }
        }
    }

    public function addTrack(AudioTrack $track): void {
        $this->tracks[] = $track;
    }

    public function getTracks(): array {
        return $this->tracks;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getnbTracks(): int {
        return $this->nbTracks;
    }

    public function getTotalDuree(): int {
        return $this->totalDuree;
    }
}