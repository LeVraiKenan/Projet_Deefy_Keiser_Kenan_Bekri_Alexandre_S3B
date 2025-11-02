<?php

namespace iutnc\deefy\action;

require_once __DIR__ . '/Action.php';
require_once __DIR__ . '/../auth/AuthnProvider.php';
require_once __DIR__ . '/../exception/AuthnException.php';

use iutnc\deefy\auth\AuthnProvider;
use iutnc\deefy\exception\AuthnException;

class AddUserAction extends Action {

    public function execute(): string {
        if ($this->http_method === 'GET') {
            return $this->executeGet();
        } else {
            return $this->executePost();
        }
    }

    protected function executeGet(): string {
        return <<<HTML
            <form method="post" action="?action=add-user" enctype="multipart/form-data" class="track-form">
                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required><br><br>

                <label for="passwd1">Mot de passe :</label>
                <input type="password" id="passwd1" name="passwd1" required><br><br>

                <label for="passwd2">Confirmer le mot de passe :</label>
                <input type="password" id="passwd2" name="passwd2" required><br><br>

                <button type="submit">S'inscrire</button>
            </form>
        HTML;
    }

    protected function executePost(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $pass1 = $_POST['passwd1'] ?? '';
        $pass2 = $_POST['passwd2'] ?? '';

        if ($pass1 !== $pass2) {
            return "<p>Les mots de passe ne correspondent pas.</p><p><a href='?action=add-user'>Réessayer</a></p>";
        }

        try {
            AuthnProvider::register($email, $pass1);
            return "<p>Utilisateur <strong>{$email}</strong> inscrit avec succès.</p><p><a href='?action=signin'>Se connecter</a></p>";
        } catch (AuthnException $e) {
            return "<p>Échec : {$e->getMessage()}</p><p><a href='?action=add-user'>Réessayer</a></p>";
        }
    }
}