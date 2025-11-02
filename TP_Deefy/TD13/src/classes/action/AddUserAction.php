<?php

namespace iutnc\deefy\action;

require_once __DIR__ . '/Action.php';

class AddUserAction extends Action {

    public function execute(): string {
        if ($this->http_method === 'GET') {
            return $this->executeGet();
        } else {
            return $this->executePost();
        }
    }

    protected function executeGet(): string {
        session_start();

        if (isset($_SESSION['user'])) {
            $u = $_SESSION['user'];
            return <<<HTML
                <h2>Utilisateur déjà inscrit</h2>
                <p><strong>Nom :</strong> {$u['nom']}</p>
                <p><strong>Email :</strong> {$u['email']}</p>
                <p><strong>Âge :</strong> {$u['age']} ans</p>
            HTML;
        }

        return <<<HTML
            <h2>Inscription</h2>
            <form method="post" action="?action=add-user">
                <label for="nom">Nom :</label>
                <input type="text" id="nom" name="nom" required><br><br>

                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required><br><br>

                <label for="age">Âge :</label>
                <input type="number" id="age" name="age" min="0" required><br><br>

                <button type="submit">Connexion</button>
            </form>
        HTML;
    }

    protected function executePost(): string {
        session_start();

        if (isset($_SESSION['user'])) {
            $u = $_SESSION['user'];
            return <<<HTML
                <h2>Utilisateur déjà inscrit</h2>
                <p><strong>Nom :</strong> {$u['nom']}</p>
                <p><strong>Email :</strong> {$u['email']}</p>
                <p><strong>Âge :</strong> {$u['age']} ans</p>
                <p>Vous ne pouvez pas réinscrire un utilisateur déjà en session.</p>
            HTML;
        }

        $nom = filter_var($_POST['nom'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $age = filter_var($_POST['age'] ?? '', FILTER_SANITIZE_NUMBER_INT);

        $_SESSION['user'] = [
            'nom' => $nom,
            'email' => $email,
            'age' => $age
        ];

        return <<<HTML
            <h2>Utilisateur inscrit</h2>
            <p><strong>Nom :</strong> {$nom}</p>
            <p><strong>Email :</strong> {$email}</p>
            <p><strong>Âge :</strong> {$age} ans</p>
        HTML;
    }
}