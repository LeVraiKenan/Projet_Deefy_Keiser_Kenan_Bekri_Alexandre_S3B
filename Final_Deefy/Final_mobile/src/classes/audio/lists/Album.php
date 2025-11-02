<?php

namespace iutnc\deefy\audio\lists;

class Album extends AudioList {
    private String $date;
    private String $artist;

    public function __construct(String $name, String $artist, String $date, array $tracks = []) {
        parent::__construct($name, $tracks);
        $this->date = $date;
        $this->artist = $artist;
    }

    public function setDate(String $date) {
        $this->date = $date;
    }

    public function setArtist(String $artist) {
        $this->artist = $artist;
    }
}