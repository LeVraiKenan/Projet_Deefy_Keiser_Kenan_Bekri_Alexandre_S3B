<?php

namespace iutnc\deefy\audio\tracks;

use iutnc\deefy\audio\tracks\AudioTrack;

class AlbumTrack extends AudioTrack {

    private String $album;
    private int $annee;
    private int $numPiste;

    public function __construct(String $title, String $NomFichier, String $album, int $numPiste) {
        parent::__construct($title, $NomFichier);
        $this->album = $album;
        $this->numPiste = $numPiste;
    }

    public function __toString() {
        return json_encode(get_object_vars($this));
    }

    public function getAlbum(): String {
        return $this->album;
    }
}