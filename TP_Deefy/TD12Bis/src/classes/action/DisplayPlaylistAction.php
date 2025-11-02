<?php
namespace iutnc\deefy\action;
require_once __DIR__ . '/Action.php';
class DisplayPlaylistAction extends Action {
    public function execute(): string {
        session_start();
        if (!isset($_SESSION['playlist'])) return "<p>Aucune playlist en session.</p>";

        $html = "<h2>Playlist : ".$_SESSION['playlist']->getName()."</h2><ul>";
        foreach ($_SESSION['playlist']->getTracks() as $track) {
            $html .= "<li>{$track->getTitle()} - {$track->getArtist()} ({$track->getDuree()} sec)</li>";
        }
        $html .= "</ul>";
        return $html;
    }
}