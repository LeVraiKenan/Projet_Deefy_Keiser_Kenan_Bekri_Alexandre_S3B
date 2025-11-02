<?php

namespace iutnc\deefy\action;

use iutnc\deefy\repository\DeefyRepository;
use iutnc\deefy\auth\AuthnProvider;

require_once __DIR__ . '/Action.php';
require_once __DIR__ . '/../repository/DeefyRepository.php';
require_once __DIR__ . '/../auth/AuthnProvider.php';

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
        $isAdmin = AuthnProvider::isAdmin();

        if ($isAdmin) {
            $stmt = $repo->getConnection()->prepare("
                SELECT playlist.id, playlist.nom, user.email as owner_email
                FROM playlist
                LEFT JOIN user2playlist ON playlist.id = user2playlist.id_pl
                LEFT JOIN user ON user2playlist.id_user = user.id
                ORDER BY playlist.nom
            ");
            $stmt->execute();
            $title = "Toutes les playlists (Administrateur)";
        } else {
            $stmt = $repo->getConnection()->prepare("
                SELECT playlist.id, playlist.nom
                FROM playlist
                JOIN user2playlist ON playlist.id = user2playlist.id_pl
                WHERE user2playlist.id_user = :uid
                ORDER BY playlist.nom
            ");
            $stmt->execute([':uid' => $_SESSION['user']['id']]);
            $title = "Mes playlists";
        }

        $rows = $stmt->fetchAll();

        if (!$rows) {
            if ($isAdmin) {
                return "<p>Aucune playlist créée sur la plateforme.</p>";
            } else {
                return "<p>Vous n'avez encore aucune playlist.</p>";
            }
        }

        $html = "<h2>{$title}</h2><ul>";
        foreach ($rows as $row) {
            $id = $row['id'];
            $nom = htmlspecialchars($row['nom']);
            
            $ownerInfo = '';
            if ($isAdmin && isset($row['owner_email'])) {
                $ownerEmail = htmlspecialchars($row['owner_email']);
                $ownerInfo = " <small>(Propriétaire: {$ownerEmail})</small>";
            }
            
            $html .= "<li><a href='?action=display-playlist&id={$id}'>{$nom}</a>{$ownerInfo}</li>";
        }
        $html .= "</ul>";

        return $html;
    }
}