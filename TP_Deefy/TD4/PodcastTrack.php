<?php

class PodcastTrack extends AudioTrack {

    public String $date;

    public function __construct(String $title, String $NomFichier) {
        parent::__construct($title, $NomFichier);
    }

    public function __toString() {
        return json_encode(get_object_vars($this));
    }
}