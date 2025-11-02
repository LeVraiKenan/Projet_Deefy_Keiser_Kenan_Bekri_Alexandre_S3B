<?php
namespace iutnc\deefy\dispatch;

use iutnc\deefy\action\DefaultAction;
use iutnc\deefy\action\DisplayPlaylistAction;
use iutnc\deefy\action\AddPlaylistAction;
use iutnc\deefy\action\AddPodcastTrackAction;
use iutnc\deefy\action\AddUserAction;
use iutnc\deefy\action\DisplayPlaylistTracksAction;
use iutnc\deefy\action\SigninAction;
use iutnc\deefy\action\LogoutUserAction;
use iutnc\deefy\action\MyPlaylistsAction;
use iutnc\deefy\action\ToggleRenderModeAction;
use iutnc\deefy\action\SearchAction;
use iutnc\deefy\auth\AuthnProvider; // Ajout de l'import

class Dispatcher {
    private string $action;

    public function __construct() {
        $this->action = $_GET['action'] ?? 'default';
    }

    public function run(): void {
        switch ($this->action) {
            case 'playlist':
            case 'display-playlist':
                $action = new DisplayPlaylistAction(); break;
            case 'add-playlist':
                $action = new AddPlaylistAction(); break;
            case 'add-track':
                $action = new AddPodcastTrackAction(); break;
            case 'add-user':
                $action = new AddUserAction(); break;
            case 'display-tracks':
                $action = new DisplayPlaylistTracksAction(); break;
            case 'signin':
                $action = new SigninAction(); break;
            case 'logout':
                $action = new LogoutUserAction(); break;
            case 'my-playlists':
                $action = new MyPlaylistsAction(); break;
            case 'toggle-mode':
                $action = new ToggleRenderModeAction(); break;
            case 'search':
                $action = new SearchAction();
                $result = $action->execute();
                echo $result;
                exit;
                break;
            default:
                $action = new DefaultAction(); break;
        }

        $html = $action->execute();
        $this->renderPage($html);
    }

    private function renderPage(string $html): void {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $userInfo = '';
        $navLinks = '';

        if (isset($_SESSION['user'])) {
            $email = htmlspecialchars($_SESSION['user']['email']);
            $isAdmin = AuthnProvider::isAdmin();
            $crownIcon = $isAdmin ? '👑 ' : ''; // Couronne pour les admins
            
            $userInfo = "<div class='user-info'>{$crownIcon}{$email}</div>";
            $modeLabel = ($_SESSION['render_mode'] ?? 0) === 0 ? 'Compact' : 'Long';
            $currentPage = $this->action === 'home' || $this->action === 'default' ? 'home' : $this->action;
            
            $navLinks = <<<NAV
                <div class="nav-links">
                    <a href="?action=home" class="nav-link {$this->getActiveClass('home', $currentPage)}">
                        <span class="nav-text">Accueil</span>
                        <div class="nav-hover-effect"></div>
                    </a>
                    <a href="?action=my-playlists" class="nav-link {$this->getActiveClass('my-playlists', $currentPage)}">
                        <span class="nav-text">Mes playlists</span>
                        <div class="nav-hover-effect"></div>
                    </a>
                    <a href="?action=add-playlist" class="nav-link {$this->getActiveClass('add-playlist', $currentPage)}">
                        <span class="nav-text">Créer</span>
                        <div class="nav-hover-effect"></div>
                    </a>
                    <a href="?action=add-track" class="nav-link {$this->getActiveClass('add-track', $currentPage)}">
                        <span class="nav-text">Ajouter</span>
                        <div class="nav-hover-effect"></div>
                    </a>
                    <a href="?action=toggle-mode" class="nav-link {$this->getActiveClass('toggle-mode', $currentPage)}">
                        <span class="nav-text">{$modeLabel}</span>
                        <div class="nav-hover-effect"></div>
                    </a>
                </div>
                
                <div class="nav-actions">
                    <div class="search-container">
                        <div class="search-box">
                            <input type="text" placeholder="Rechercher..." id="search-input">
                        </div>
                        <div class="search-results" id="search-results"></div>
                    </div>
                    <a href="?action=logout" class="logout-btn">
                        <span class="logout-text">Déconnexion</span>
                    </a>
                </div>
            NAV;
        } else {
            $currentPage = $this->action === 'home' || $this->action === 'default' ? 'home' : $this->action;
            
            $navLinks = <<<NAV
                <div class="nav-links">
                    <a href="?action=home" class="nav-link {$this->getActiveClass('home', $currentPage)}">
                        <span class="nav-text">Accueil</span>
                        <div class="nav-hover-effect"></div>
                    </a>
                </div>
                
                <div class="nav-actions">
                    <div class="search-container">
                        <div class="search-box">
                            <input type="text" placeholder="Rechercher..." id="search-input" disabled>
                        </div>
                        <div class="search-results" id="search-results"></div>
                    </div>
                    <div class="auth-buttons">
                        <a href="?action=add-user" class="auth-btn signup-btn">
                            <span class="auth-text">Inscription</span>
                        </a>
                        <a href="?action=signin" class="auth-btn login-btn">
                            <span class="auth-text">Connexion</span>
                        </a>
                    </div>
                </div>
            NAV;
        }

        echo <<<HTML
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Deefy - Votre plateforme musicale</title>
            <link rel="stylesheet" href="css/style.css" media="(min-width: 768px)">
            <link rel="stylesheet" href="css/mobile_style.css" media="(max-width: 767px)">
            <script src="js/global.js"></script>
            <script src="js/player.js"></script>
            <script src="js/search.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
        </head>
        <body>
            <video autoplay muted playsinline class="intro-video" id="intro-video">
                <source src="media/Deefy.mp4" type="video/mp4">
            </video>
            <div class="content">
                <header>
                    <div class="header-content">
                        <div class="header-left">
                            <div class="logo-container">
                                <img src="media/default.png" alt="Deefy" class="logo">
                                <h1>Deefy</h1>
                            </div>
                        </div>
                        <div class="header-right">
                            {$userInfo}
                        </div>
                    </div>
                </header>
                <nav>
                    {$navLinks}
                </nav>
                <main>{$html}</main>
                <footer>
                    <p>© 2025 Deefy — Projet IUT Nancy-Charlemagne</p>
                </footer>
            </div>
        </body>
        </html>
        HTML;
    }

    private function getActiveClass(string $page, string $currentPage): string {
        return $page === $currentPage ? 'active' : '';
    }
}