<?php
namespace iutnc\deefy\action;
require_once __DIR__ . '/Action.php';
use iutnc\deefy\audio\lists\Playlist;
require_once __DIR__ . '/../audio/lists/Playlist.php';

class AddPlaylistAction extends Action {
    public function execute(): string {
        session_start();
        $_SESSION['playlist'] = new Playlist();
        return "<p>Playlist créée en session.</p>";
    }
}