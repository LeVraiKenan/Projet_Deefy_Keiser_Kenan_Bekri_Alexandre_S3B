<?php

namespace iutnc\deefy\action;

require_once __DIR__ . '/Action.php';

class LogoutUserAction extends Action {

    public function execute(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['user']);
        return "<p>Déconnexion réussie. <a href='?action=home'>Retour à l'accueil</a></p>";
    }
}