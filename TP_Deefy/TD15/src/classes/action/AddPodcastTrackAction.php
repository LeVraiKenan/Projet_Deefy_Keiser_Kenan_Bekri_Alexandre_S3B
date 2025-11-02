<?php
namespace iutnc\deefy\action;
require_once __DIR__ . '/Action.php';
use iutnc\deefy\audio\tracks\PodcastTrack;
use iutnc\deefy\render\AudioListRenderer;
require_once __DIR__ . '/../audio/tracks/PodcastTrack.php';
require_once __DIR__ . '/../render/Renderer.php';
require_once __DIR__ . '/../render/AudioListRenderer.php';
require_once __DIR__ . '/../repository/DeefyRepository.php';
use iutnc\deefy\repository\DeefyRepository;

class AddPodcastTrackAction extends Action {
    public function execute(): string {
        if ($this->http_method === 'GET') {
            return $this->executeGet();
        } else {
            return $this->executePost();
        }
    }

    protected function executeGet(): string {
        return <<<HTML
            <h2>Ajouter une piste audio</h2>
            <form method="post" action="?action=add-track" enctype="multipart/form-data">
                <label for="title">Titre :</label>
                <input type="text" id="title" name="title" required><br>

                <label for="artist">Artiste :</label>
                <input type="text" id="artist" name="artist" required><br>

                <label for="file">Nom du fichier :</label>
                <input type="text" id="file" name="file" value="audio.mp3" required><br>

                <label for="genre">Genre :</label>
                <input type="text" id="genre" name="genre"><br>

                <label for="duree">Durée (en secondes) :</label>
                <input type="number" id="duree" name="duree" value="180"><br>

                <label for="userfile">Fichier audio (.mp3) :</label>
                <input type="file" name="userfile" accept=".mp3" required><br>

                <button type="submit">Ajouter</button>
            </form>
        HTML;
    }

    protected function executePost(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $uploadDir = realpath(__DIR__ . '/../../../') . '/audio/';
        $originalName = $_FILES['userfile']['name'];
        $fileType = $_FILES['userfile']['type'];
        $tmpPath = $_FILES['userfile']['tmp_name'];

        if (
            substr($originalName, -4) !== '.mp3' ||
            $fileType !== 'audio/mpeg' ||
            str_ends_with($originalName, '.php')
        ) {
            return "<p>Fichier invalide. Seuls les fichiers .mp3 sont autorisés.</p>";
        }

        $randomName = uniqid('track_', true) . '.mp3';
        $destination = $uploadDir . $randomName;

        if (!move_uploaded_file($tmpPath, $destination)) {
            return "<p>Erreur lors de l’upload du fichier.</p>";
        }


        if (!isset($_SESSION['playlist'])) return "<p>Playlist non initialisée.</p>";
        $title = filter_var($_POST['title'] ?? 'Titre inconnu', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $file = filter_var($_POST['file'] ?? 'fichier.mp3', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $artist = filter_var($_POST['artist'] ?? 'Artiste inconnu', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $genre = filter_var($_POST['genre'] ?? 'Genre inconnu', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $duree = isset($_POST['duree']) ? intval($_POST['duree']) : 180;

        $track = new PodcastTrack($title, 'audio/' . $randomName);
        $track->setArtist($artist);
        $track->setGenre($genre);
        $track->setDuree($duree);

        $repo = DeefyRepository::getInstance();
        $repo->saveTrack($track);
        $repo->addTrackToPlaylist($track->id, $_SESSION['playlist']->id, $_SESSION['playlist']->getTrackCount() + 1);

        $_SESSION['playlist']->addTrack($track);

        $renderer = new AudioListRenderer($_SESSION['playlist']);
        $rendered = $renderer->render();

        return <<<HTML
            <p>Piste <strong>{$title}</strong> ajoutée à la playlist.</p>
            {$rendered}
            <p><a href="?action=add-track">Ajouter encore une piste</a></p>
        HTML;
    }
}