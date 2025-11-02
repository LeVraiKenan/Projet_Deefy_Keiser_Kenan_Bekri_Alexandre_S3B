<?php
require_once 'AudioTrack.php';

class AlbumTrack extends AudioTrack {

    public String $album;
    public int $annee;
    public int $numPiste;

    public function __construct(String $title, String $NomFichier, String $album, int $numPiste) {
        parent::__construct($title, $NomFichier);
        $this->album = $album;
        $this->numPiste = $numPiste;
    }

    public function __toString() {
        return json_encode(get_object_vars($this));
    }
}