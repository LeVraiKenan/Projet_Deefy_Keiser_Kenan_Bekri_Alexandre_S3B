<?php

namespace iutnc\deefy\action;
require_once __DIR__ . '/../repository/DeefyRepository.php';
require_once __DIR__ . '/../render/AudioTrackRenderer.php';
use iutnc\deefy\repository\DeefyRepository;
use iutnc\deefy\render\AudioTrackRenderer;

class DisplayPlaylistTracksAction extends Action {

    public function execute(): string {
        $repo = DeefyRepository::getInstance();
        $playlists = $repo->findAllPlaylists();

        $selectedId = $_POST['playlist_id'] ?? $playlists[0]->id;
        $tracks = $repo->findTracksByPlaylistId($selectedId);

        $html = '<h2>Choisir une playlist</h2>';
        $html .= '<form method="post" action="?action=display-tracks">';
        $html .= '<select name="playlist_id">';
        foreach ($playlists as $pl) {
            $selected = ($pl->id == $selectedId) ? 'selected' : '';
            $html .= "<option value=\"{$pl->id}\" {$selected}>{$pl->getName()}</option>";
        }
        $html .= '</select>';
        $html .= '<button type="submit">Afficher les pistes</button>';
        $html .= '</form>';

        $html .= '<h3>Pistes associées :</h3><ul>';
        foreach ($tracks as $t) {
            $renderer = new AudioTrackRenderer($t);
            $html .= $renderer->render(1);
        }
        $html .= '</ul>';

        return $html;
    }
}