<?php

namespace iutnc\deefy\audio\lists;
use iutnc\deefy\audio\tracks\AudioTrack;

class AudioList {
    private String $name;
    private int $nbTracks;
    private int $totalDuree;
    protected array $tracks = [];

    public function __construct(String $name, array $tracks = []) {
        $this->tracks = $tracks;
        $this->name = $name;
        $this->nbTracks = count($tracks);
        while ($track = current($tracks)) {
            $this->totalDuree += $track->getDuree();
            next($tracks);
        }
    }

    public function addTrack(AudioTrack $track): void {
        $this->tracks[] = $track;
    }

    public function getTracks(): array {
        return $this->tracks;
    }

    public function __getName() {
        return $this->name;
    }

    public function __getnbTracks() {
        return $this->nbTracks;
    }

    public function __getTotalDuree() {
        return $this->totalDuree;
    }



}