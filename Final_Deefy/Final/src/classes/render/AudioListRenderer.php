<?php

namespace iutnc\deefy\render;

require_once 'src/classes/render/Renderer.php';

use iutnc\deefy\audio\lists\AudioList;

class AudioListRenderer implements Renderer {

    public AudioList $list;

    public function __construct(AudioList $list) {
        $this->list = $list;
    }

    public function render(int $selector = 0): string {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $selector = $_SESSION['render_mode'] ?? 0;

        $res = "<h2>{$this->list->getName()}</h2><div class='track-list'>";
        foreach ($this->list->getTracks() as $track) {
            $temp = new AudioTrackRenderer($track);
            $res .= $temp->render($selector);
        }
        $res .= "<p><strong>Total :</strong> {$this->list->getnbTracks()} pistes, {$this->list->getTotalDuree()} sec</p></div>";
        return $res;
    }
}