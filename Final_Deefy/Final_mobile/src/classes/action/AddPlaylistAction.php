<?php
namespace iutnc\deefy\action;
require_once __DIR__ . '/Action.php';
use iutnc\deefy\audio\lists\Playlist;
use iutnc\deefy\render\AudioListRenderer;
require_once __DIR__ . '/../audio/lists/AudioList.php';
require_once __DIR__ . '/../audio/lists/Playlist.php';
require_once __DIR__ . '/../render/Renderer.php';
require_once __DIR__ . '/../render/AudioTrackRenderer.php';
require_once __DIR__ . '/../render/AudioListRenderer.php';
require_once __DIR__ . '/../repository/DeefyRepository.php';
use iutnc\deefy\repository\DeefyRepository;

class AddPlaylistAction extends Action {
    public function execute(): string {
        if ($this->http_method === 'GET') {
            return $this->executeGet();
        } else {
            return $this->executePost();
        }
    }

    protected function executeGet(): string {
        return <<<HTML
            <form method="post" action="?action=add-playlist" enctype="multipart/form-data" class="track-form">
                <label for="playlist-name">Nom de la playlist :</label>
                <input type="text" id="playlist-name" name="playlist-name" required>
                <button type="submit">Créer</button>
            </form>
        HTML;

    }

    protected function executePost(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            return "<p>Vous devez être connecté pour créer une playlist.</p>";
        }
        $userId = $_SESSION['user']['id'];

        $rawName = $_POST['playlist-name'] ?? 'Sans nom';
        $name = filter_var($rawName, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $playlist = new Playlist($name);

        $repo = DeefyRepository::getInstance();
        $repo->savePlaylist($playlist, $userId);

        $_SESSION['playlist'] = $playlist;

        $renderer = new AudioListRenderer($playlist);
        $renderedList = $renderer->render();
        return <<<HTML
            <p>Playlist <strong>{$name}</strong> créée et enregistrée en session.</p>
            {$renderedList}
            <p><a href="?action=add-track">Ajouter une piste</a></p>
        HTML;

    }
}