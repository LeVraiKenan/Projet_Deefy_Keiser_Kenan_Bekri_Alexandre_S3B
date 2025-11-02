<?php
namespace iutnc\deefy\action;
require_once __DIR__ . '/Action.php';
require_once __DIR__ . '/../repository/DeefyRepository.php';

use iutnc\deefy\repository\DeefyRepository;

class DefaultAction extends Action {
    public function execute(): string {
        $repo = DeefyRepository::getInstance();
        
        $totalPlaylists = count($repo->findAllPlaylists());
        $totalTracks = count($repo->findAllTracks());
        
        return <<<HTML
            <div class="home-hero">
                <div class="hero-content">
                    <h1 class="hero-title">Deefy </br> Là où Spotify s'inspire.</h1>
                    <p class="hero-subtitle">
                        Découvrez Deefy - La plateforme ultime qui révolutionne votre expérience musicale 
                        avec des playlists personnalisées et un design qui écrase spotify.
                        </br>Parce que ta musique mérite mieux qu’un algorithme suédois.
                    </p>
                    
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number">{$totalPlaylists}+</span>
                            <span class="stat-label">Playlists Créées</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{$totalTracks}+</span>
                            <span class="stat-label">Pistes Disponibles</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">24/7</span>
                            <span class="stat-label">Service Actif</span>
                        </div>
                    </div>
                    
                    <div class="cta-buttons">
                        <a href="?action=my-playlists" class="cta-primary">
                            Explorer ma musique
                        </a>
                        <a href="?action=add-playlist" class="cta-secondary">
                            Créer une playlist
                        </a>
                    </div>
                </div>
            </div>
        HTML;
    }
}