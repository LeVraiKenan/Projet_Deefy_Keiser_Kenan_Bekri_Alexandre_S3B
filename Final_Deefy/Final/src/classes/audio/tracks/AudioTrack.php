<?php

namespace iutnc\deefy\audio\tracks;

class AudioTrack {

    private String $title;
    private String $artist;
    public ?String $genre = null;
    private int $duree = 0;
    private String $NomFichier;
    private String $coverFile;

    public function __construct(String $title, String $NomFichier) {
        $this->title = $title;
        $this->NomFichier = $NomFichier;
    }

    public function getTitle(): String {
        return $this->title;
    }

    public function getNomFichier(): String {
        return $this->NomFichier;
    }

    public function getcoverFile(): string {
        return $this->coverFile !== '' ? $this->coverFile : 'media/default.png';
    }

    public function setDuree(int $duree): void {
        $this->duree = $duree;
    }

    public function setGenre(String $genre): void {
        $this->genre = $genre;
    }

    public function setArtist(String $artist): void {
        $this->artist = $artist;
    }

    public function getDuree(): int {
        return $this->duree;
    }

    public function getArtist(): String {
        return $this->artist;
    }

    public function setCoverFile(String $coverFile): void {
        $this->coverFile = $coverFile;
    }
}
