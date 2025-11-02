<?php

namespace iutnc\deefy\action;
require_once __DIR__ . '/Action.php';

class HomeAction extends Action {

    public function execute(): string {
        // Tu peux ici récupérer la playlist active depuis la session
        $playlistName = $_SESSION['current_playlist'] ?? 'Road Trip';

        return <<<HTML
        <div class="main-layout">
            <aside class="sidebar">
                <h2>🎧 Vos playlists</h2>
                <ul class="playlist-list">
                    <li class="active">{$playlistName}</li>
                    <li>Party</li>
                    <li>Summer Vibes</li>
                    <li>Liked Songs</li>
                </ul>
                <a href="?action=create-playlist" class="btn-create">+ Créer une playlist</a>
            </aside>

            <section class="track-view">
                <div class="track previous">
                    <img src="covers/prev.jpg" alt="Previous" />
                </div>
                <div class="track current">
                    <img src="covers/current.jpg" alt="Playing" />
                    <div class="reflection"></div>
                </div>
                <div class="track next">
                    <img src="covers/next.jpg" alt="Next" />
                </div>
            </section>
        </div>
        HTML;
    }
}