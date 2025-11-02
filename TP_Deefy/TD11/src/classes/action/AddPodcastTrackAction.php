<?php
namespace iutnc\deefy\action;
require_once __DIR__ . '/Action.php';
use iutnc\deefy\audio\tracks\PodcastTrack;
require_once __DIR__ . '/../audio/tracks/PodcastTrack.php';

class AddPodcastTrackAction extends Action {
    public function execute(): string {
        session_start();
        if (!isset($_SESSION['playlist'])) return "<p>Playlist non initialisée.</p>";

        $title = $_GET['title'] ?? 'Titre inconnu';
        $file = $_GET['file'] ?? 'fichier.mp3';
        $artist = $_GET['artist'] ?? 'Artiste inconnu';
        $genre = $_GET['genre'] ?? 'Genre inconnu';
        $duree = isset($_GET['duree']) ? intval($_GET['duree']) : 180;

        $track = new PodcastTrack($title, $file);
        $track->setArtist($artist);
        $track->setGenre($genre);
        $track->setDuree($duree);

        $_SESSION['playlist']->addTrack([
            'title' => $track->getTitle(),
            'artist' => $track->getArtist(),
            'genre' => "Podcast",
            'duration' => $track->getDuree(),
            'file' => $track->getNomFichier()
        ]);

        return "<p>Podcast ajouté à la playlist.</p>";
    }
}