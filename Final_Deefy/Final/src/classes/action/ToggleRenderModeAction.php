<?php

namespace iutnc\deefy\action;

class ToggleRenderModeAction extends Action {

    public function execute(): string {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['render_mode'] = ($_SESSION['render_mode'] ?? 0) === 0 ? 1 : 0;
        header('Location: ?action=home');
        exit;
    }
}