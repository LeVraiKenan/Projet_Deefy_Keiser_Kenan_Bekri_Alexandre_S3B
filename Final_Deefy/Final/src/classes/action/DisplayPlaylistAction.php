<?php

namespace iutnc\deefy\action;

use iutnc\deefy\auth\Authz;
use iutnc\deefy\repository\DeefyRepository;
use iutnc\deefy\exception\AuthnException;

require_once __DIR__ . '/Action.php';
require_once __DIR__ . '/../auth/Authz.php';
require_once __DIR__ . '/../repository/DeefyRepository.php';

class DisplayPlaylistAction extends Action {

    public function execute(): string {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) return "<p>Vous devez être connecté pour voir une playlist.</p>";

        $id = $_GET['id'] ?? null;
        if (!$id || !is_numeric($id)) return "<p>ID de playlist invalide.</p>";

        try {
            Authz::checkPlaylistOwner((int)$id);
            $repo = DeefyRepository::getInstance();
            $playlist = $repo->findPlaylistById((int)$id);
            if (!$playlist) return "<p>Playlist introuvable.</p>";

            $_SESSION['playlist'] = $playlist;
            $tracks = $playlist->getTracks();
            if (count($tracks) === 0) return "<p>Cette playlist ne contient aucune piste.</p>";

            ob_start();
            ?>
            <div class="player-container">
                <div class="player-main">
                    <div class="player-left">
                        <div class="carousel">
                            <img class="carousel-img prev" src="<?= $tracks[count($tracks)-1]->getcoverFile() ?>">
                            <img class="carousel-img current" src="<?= $tracks[0]->getcoverFile() ?>">
                            <div class="track-title-overlay" id="track-title-overlay">
                                <?= htmlspecialchars($tracks[0]->getTitle()) ?>
                            </div>
                            <img class="carousel-img next" src="<?= $tracks[1 % count($tracks)]->getcoverFile() ?>">
                            <div class="carousel-arrows">
                                <button class="arrow left" id="arrow-left">←</button>
                                <button class="arrow right" id="arrow-right">→</button>
                            </div>
                        </div>
                    </div>

                    <div class="player-right">
                        <ul class="track-list-sortable" id="track-list">
                        <?php foreach ($tracks as $index => $track): ?>
                            <li data-index="<?= $index ?>" 
                                data-src="<?= $track->getNomFichier() ?>" 
                                data-cover="<?= $track->getcoverFile() ?>">
                                <?= htmlspecialchars($track->getTitle()) ?>
                            </li>
                        <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="player-controls">
                    <button class="control-btn" id="prev-btn">⏮</button>
                    <button class="control-btn" id="play-btn">⏯</button>
                    <button class="control-btn" id="next-btn">⏭</button>
                    <div class="progress-bar">
                        <div class="progress-fill" id="progress-fill"></div>
                    </div>
                    <div class="time-display" id="time-display">00:00 / 00:00</div>
                </div>

                <audio id="playlist-player" src="<?= $tracks[0]->getNomFichier() ?>"></audio>
            </div>
            <script src="js/player.js"></script>
            <?php
            return ob_get_clean();

        } catch (AuthnException $e) {
            return "<p>Accès refusé : {$e->getMessage()}</p>";
        }
    }
}