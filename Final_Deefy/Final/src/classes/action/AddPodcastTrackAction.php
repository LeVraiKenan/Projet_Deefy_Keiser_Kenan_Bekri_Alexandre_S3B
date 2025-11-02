<?php

namespace iutnc\deefy\action;

use iutnc\deefy\audio\tracks\PodcastTrack;
use iutnc\deefy\render\AudioListRenderer;
use iutnc\deefy\repository\DeefyRepository;

require_once __DIR__ . '/Action.php';
require_once __DIR__ . '/../audio/tracks/PodcastTrack.php';
require_once __DIR__ . '/../render/AudioListRenderer.php';
require_once __DIR__ . '/../repository/DeefyRepository.php';

class AddPodcastTrackAction extends Action {

    public function execute(): string {
        return $this->http_method === 'GET' ? $this->executeGet() : $this->executePost();
    }

    protected function executeGet(): string {
        return <<<HTML
        <form method="post" action="?action=add-track" enctype="multipart/form-data" class="track-form">
            <label for="title">Titre :</label>
            <input type="text" id="title" name="title" required>

            <label for="artist">Artiste :</label>
            <input type="text" id="artist" name="artist" required>

            <div class="file-input-group">
                <label for="userfile">Fichier audio (.mp3) :</label>
                <div class="file-input-wrapper">
                    <input type="file" name="userfile" id="userfile" accept=".mp3" required class="file-input">
                </div>
            </div>

            <div class="file-input-group">
                <label for="coverfile">Image de preview (.jpg/.png) :</label>
                <div class="file-input-wrapper">
                    <input type="file" name="coverfile" id="coverfile" accept=".jpg,.jpeg,.png" class="file-input">
                </div>
            </div>

            <button type="submit">Ajouter</button>
        </form>
        HTML;
    }

    protected function executePost(): string {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['playlist'])) return "<p>Playlist non initialisée.</p>";

        $audioDir = realpath(__DIR__ . '/../../../') . '/audio/';
        $coverDir = realpath(__DIR__ . '/../../../') . '/media/';

        $audioName = $_FILES['userfile']['name'];
        $audioType = $_FILES['userfile']['type'];
        $audioTmp = $_FILES['userfile']['tmp_name'];

        if (substr($audioName, -4) !== '.mp3' || $audioType !== 'audio/mpeg' || str_ends_with($audioName, '.php')) {
            return "<p>Fichier audio invalide.</p>";
        }

        $audioFinal = uniqid('track_', true) . '.mp3';
        $audioPath = $audioDir . $audioFinal;
        if (!move_uploaded_file($audioTmp, $audioPath)) {
            return "<p>Erreur lors de l’upload audio.</p>";
        }

        $coverFinal = '';
        if (!empty($_FILES['coverfile']['name'])) {
            $coverName = $_FILES['coverfile']['name'];
            $coverType = $_FILES['coverfile']['type'];
            $coverTmp = $_FILES['coverfile']['tmp_name'];

            if (!in_array($coverType, ['image/jpeg', 'image/png'])) {
                return "<p>Image invalide. Formats acceptés : .jpg, .png</p>";
            }

            $ext = pathinfo($coverName, PATHINFO_EXTENSION);
            $coverFinal = uniqid('cover_', true) . '.' . $ext;
            $coverPath = $coverDir . $coverFinal;
            if (!move_uploaded_file($coverTmp, $coverPath)) {
                return "<p>Erreur lors de l’upload de l’image.</p>";
            }
        }

        $title = filter_var($_POST['title'] ?? 'Titre inconnu', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $artist = filter_var($_POST['artist'] ?? 'Artiste inconnu', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $track = new PodcastTrack($title, 'audio/' . $audioFinal);
        $track->setArtist($artist);
        $track->setCoverFile('media/' . $coverFinal);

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