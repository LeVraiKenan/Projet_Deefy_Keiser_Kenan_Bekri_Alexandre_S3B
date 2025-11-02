<?php
namespace iutnc\deefy\action;
require_once __DIR__ . '/Action.php';
class DefaultAction extends Action {
    public function execute(): string {
        return "<h1>Bienvenue !</h1>";
    }
}