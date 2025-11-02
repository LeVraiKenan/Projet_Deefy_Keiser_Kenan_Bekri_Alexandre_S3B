<?php

namespace iutnc\deefy\audio\tracks;
require_once __DIR__ . '/AudioTrack.php';

class PodcastTrack extends AudioTrack {

    private String $date;

    public function __construct(String $title, String $NomFichier) {
        parent::__construct($title, $NomFichier);
    }

    public function __toString() {
        return json_encode(get_object_vars($this));
    }
}