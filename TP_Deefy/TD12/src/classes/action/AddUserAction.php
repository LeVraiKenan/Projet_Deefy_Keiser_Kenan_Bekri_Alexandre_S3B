<?php

namespace iutnc\deefy\action;

require_once __DIR__ . '/Action.php';

class AddUserAction extends Action {

    public function execute(): string {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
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
        } else {
            $nom = filter_var($_POST['nom'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $age = filter_var($_POST['age'] ?? '', FILTER_SANITIZE_NUMBER_INT);

            return "<p>Nom : {$nom}, Email : {$email}, Âge : {$age} ans</p>";
        }
    }
}