<?php

namespace iutnc\deefy\auth;

use iutnc\deefy\exception\AuthnException;
use iutnc\deefy\repository\DeefyRepository;

require_once __DIR__ . '/../exception/AuthnException.php';
require_once __DIR__ . '/AuthnProvider.php';
require_once __DIR__ . '/../repository/DeefyRepository.php';

class Authz {

    public static function checkRole(int $expectedRole): void {
        $user = AuthnProvider::getSignedInUser();
        if ($user['role'] !== $expectedRole) {
            throw new AuthnException("Accès interdit : rôle insuffisant.");
        }
    }

    public static function checkPlaylistOwner(int $idPlaylist): void {
        $user = AuthnProvider::getSignedInUser();
        $repo = DeefyRepository::getInstance();

        $stmt = $repo->getConnection()->prepare("
            SELECT COUNT(*) FROM user2playlist
            WHERE id_pl = :id AND id_user = :uid
        ");
        $stmt->execute([
            ':id' => $idPlaylist,
            ':uid' => $user['id']
        ]);
        $count = $stmt->fetchColumn();

        if ($count == 0 && $user['role'] !== 100) {
            throw new AuthnException("Accès interdit : vous n'êtes pas propriétaire de cette playlist.");
        }
    }
}