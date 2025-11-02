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


class Dispatcher {
    private string $action;

    public function __construct() {
        $this->action = $_GET['action'] ?? 'default';
    }

    public function run(): void {
        switch ($this->action) {
            case 'playlist':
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
            case 'display-playlist':
                $action = new DisplayPlaylistAction(); break;
            case 'logout':
                $action = new LogoutUserAction(); break;
            case 'my-playlists':
                $action = new MyPlaylistsAction(); break;
            default:
                $action = new DefaultAction(); break;
        }

        $html = $action->execute();
        $this->renderPage($html);
    }

    private function renderPage(string $html): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userInfo = '';
        if (isset($_SESSION['user'])) {
            $email = htmlspecialchars($_SESSION['user']['email']);
            $userInfo = "<p>👤 Connecté en tant que <strong>{$email}</strong> | <a href='?action=logout'>Déconnexion</a></p>";
        }

        echo <<<HTML
            <!DOCTYPE html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <title>DeefyApp</title>
                <link rel="stylesheet" href="css/style.css">
            </head>
            <body>
                <header>
                    <h1>DeefyApp</h1>
                    {$userInfo}
                    <nav>
                        <a href="?action=home">Accueil</a>
                        <a href="?action=add-user">Inscription</a>
                        <a href="?action=add-playlist">Créer une playlist</a>
                        <a href="?action=add-track">Ajouter une piste</a>
                        <a href="?action=display-tracks">Voir les pistes par playlist</a>
                        <a href="?action=signin">Connexion</a>
                        <a href="?action=display-playlists">Voir les playlists</a>
                        <a href="?action=logout">Déconnexion</a>
                        <a href="?action=my-playlists">Mes playlists</a>
                    </nav>
                </header>
                <main>
                    {$html}
                </main>
                <footer style="text-align:center; padding:1rem; color:#666;">
                <p>© 2025 DeefyApp — Projet IUT Nancy-Charlemagne</p>
                </footer>
            </body>
            </html>
        HTML;

    }
}