<?php
namespace iutnc\deefy\dispatch;

use iutnc\deefy\action\DefaultAction;
use iutnc\deefy\action\DisplayPlaylistAction;
use iutnc\deefy\action\AddPlaylistAction;
use iutnc\deefy\action\AddPodcastTrackAction;
use iutnc\deefy\action\AddUserAction;
use iutnc\deefy\action\DisplayPlaylistTracksAction;
use iutnc\deefy\action\SigninAction;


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
            default:
                $action = new DefaultAction(); break;
        }

        $html = $action->execute();
        $this->renderPage($html);
    }

    private function renderPage(string $html): void {
        echo <<<HTML
            <!DOCTYPE html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <title>DeefyApp</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    nav a { margin-right: 15px; text-decoration: none; color: #0077cc; }
                    nav a:hover { text-decoration: underline; }
                    header { margin-bottom: 20px; }
                </style>
            </head>
            <body>
                <header>
                    <h1>DeefyApp</h1>
                    <nav>
                        <a href="?action=home">Accueil</a>
                        <a href="?action=add-user">Inscription</a>
                        <a href="?action=add-playlist">Créer une playlist</a>
                        <a href="?action=add-track">Ajouter une piste</a>
                        <a href="?action=display-tracks">Voir les pistes par playlist</a>
                        <a href="?action=signin">Connexion</a>
                    </nav>
                </header>
                <main>
                    {$html}
                </main>
            </body>
            </html>
        HTML;

    }
}