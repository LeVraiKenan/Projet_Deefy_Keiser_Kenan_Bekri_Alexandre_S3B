<?php

namespace iutnc\deefy\action;

use iutnc\deefy\repository\DeefyRepository;

require_once __DIR__ . '/Action.php';
require_once __DIR__ . '/../repository/DeefyRepository.php';

class MyPlaylistsAction extends Action {

    public function execute(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user'])) {
            return "<p>Vous devez être connecté pour voir vos playlists.</p>";
        }

        $email = $_SESSION['user']['email'];
        $repo = DeefyRepository::getInstance();

        $stmt = $repo->getConnection()->prepare("
            SELECT playlist.id, playlist.nom
            FROM playlist
            JOIN user2playlist ON playlist.id = user2playlist.id_pl
            WHERE user2playlist.id_user = :uid
        ");
        $stmt->execute([':uid' => $_SESSION['user']['id']]);
        $rows = $stmt->fetchAll();

        if (!$rows) return "<p>Vous n'avez encore aucune playlist.</p>";

        $html = "<h2>Mes playlists</h2><ul>";
        foreach ($rows as $row) {
            $id = $row['id'];
            $nom = htmlspecialchars($row['nom']);
            $html .= "<li><a href='?action=display-playlist&id={$id}'>{$nom}</a></li>";
        }
        $html .= "</ul>";

        return $html;
    }
}