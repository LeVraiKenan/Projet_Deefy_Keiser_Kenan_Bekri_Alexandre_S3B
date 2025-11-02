<?php
namespace iutnc\deefy\dispatch;

use iutnc\deefy\action\DefaultAction;
use iutnc\deefy\action\DisplayPlaylistAction;
use iutnc\deefy\action\AddPlaylistAction;
use iutnc\deefy\action\AddPodcastTrackAction;
use iutnc\deefy\action\HomeAction;
require_once __DIR__ . '/../action/HomeAction.php';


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
            case 'home':
                $action = new HomeAction(); break;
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
                <link rel="stylesheet" href="css/style.css">
            </head>
            <body>
                <header>
                    <h1>DeefyApp</h1>
                    <nav>
                        <a href="?action=home">Accueil</a>
                        <a href="?action=signup">Inscription</a>
                        <a href="?action=add-playlist">Créer une playlist</a>
                        <a href="?action=add-track">Ajouter une piste</a>
                    </nav>
                </header>
                <main>
                    {$html}
                </main>
                <script>
                    function handleTrackClick(index) {
                        alert("Track " + index + " clicked");
                        // Tu pourras ici gérer la navigation entre pistes
                    }
                </script>
            </body>
            </html>
        HTML;

    }
}