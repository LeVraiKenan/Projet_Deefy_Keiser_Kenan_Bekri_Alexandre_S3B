<?php

namespace iutnc\deefy\action;

use iutnc\deefy\auth\Authz;
use iutnc\deefy\repository\DeefyRepository;
use iutnc\deefy\exception\AuthnException;
use iutnc\deefy\render\AudioListRenderer;

require_once __DIR__ . '/Action.php';
require_once __DIR__ . '/../auth/Authz.php';
require_once __DIR__ . '/../repository/DeefyRepository.php';
require_once __DIR__ . '/../render/AudioListRenderer.php';

class DisplayPlaylistAction extends Action {

    public function execute(): string {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            return "<p>Vous devez être connecté pour voir une playlist.</p>";
        }

        $id = $_GET['id'] ?? null;
        if (!$id || !is_numeric($id)) {
            return "<p>ID de playlist invalide.</p>";
        }

        try {
            Authz::checkPlaylistOwner((int)$id);

            $repo = DeefyRepository::getInstance();
            $playlist = $repo->findPlaylistById((int)$id);
            if (!$playlist) return "<p>Playlist introuvable.</p>";

            $_SESSION['playlist'] = $playlist;

            $renderer = new AudioListRenderer($playlist);
            return $renderer->render();

        } catch (AuthnException $e) {
            return "<p>Accès refusé : {$e->getMessage()}</p>";
        }
    }
}