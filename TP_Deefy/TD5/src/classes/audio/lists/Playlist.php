<?php

namespace iutnc\deefy\audio\lists;

class Playlist {
    private $tracks = [];
    private $trackCount = 0;
    private $totalDuration = 0;


    public function __construct() {
        $this->tracks = [];
        $this->trackCount = 0;
        $this->totalDuration = 0;
    }

    public function addTrack($track) {
        if (!in_array($track, $this->tracks, true)) {
            $this->tracks[] = $track;
            $this->trackCount++;
            if (isset($track['duration'])) {
                $this->totalDuration += $track['duration'];
            }
        }
    }

    public function removeTrack($index) {
        if (isset($this->tracks[$index])) {
            if (isset($this->tracks[$index]['duration'])) {
                $this->totalDuration -= $this->tracks[$index]['duration'];
            }
            array_splice($this->tracks, $index, 1);
            $this->trackCount--;
        }
    }

    public function addTracks(array $tracks) {
        foreach ($tracks as $track) {
            $this->addTrack($track);
        }
    }

    public function getTrackCount() {
        return $this->trackCount;
    }

    public function getTotalDuration() {
        return $this->totalDuration;
    }

    public function getTracks() {
        return $this->tracks;
    }
}