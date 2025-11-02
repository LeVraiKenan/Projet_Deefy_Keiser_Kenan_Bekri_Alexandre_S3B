<?php

namespace iutnc\deefy\action;

use iutnc\deefy\auth\AuthnProvider;
use iutnc\deefy\exception\AuthnException;

require_once __DIR__ . '/Action.php';
require_once __DIR__ . '/../auth/AuthnProvider.php';
require_once __DIR__ . '/../exception/AuthnException.php';

class SigninAction extends Action {

    public function execute(): string {
        if ($this->http_method === 'GET') {
            return $this->executeGet();
        } else {
            return $this->executePost();
        }
    }

    protected function executeGet(): string {
        return <<<HTML
            <form method="post" action="?action=signin" enctype="multipart/form-data" class="track-form">
                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required><br><br>

                <label for="passwd">Mot de passe :</label>
                <input type="password" id="passwd" name="passwd" required><br><br>

                <button type="submit">Se connecter</button>
            </form>
        HTML;
    }

    protected function executePost(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $passwd = $_POST['passwd'] ?? '';

        try {
            AuthnProvider::signin($email, $passwd);
            return <<<HTML
                <p>Authentification réussie pour <strong>{$email}</strong></p>
                <p><a href="?action=home">Retour à l'accueil</a></p>
            HTML;
        } catch (AuthnException $e) {
            return <<<HTML
                <p>Échec : {$e->getMessage()}</p>
                <p><a href="?action=signin">Réessayer</a></p>
            HTML;
        }
    }
}