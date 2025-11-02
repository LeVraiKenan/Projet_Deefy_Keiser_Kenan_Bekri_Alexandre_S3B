<?php

class AudioTrack {

    public String $title;
    public String $artist;
    public String $genre;
    public int $duree;
    public String $NomFichier;

    public function __construct(String $title, String $NomFichier) {
        $this->title = $title;
        $this->NomFichier = $NomFichier;
    }
}