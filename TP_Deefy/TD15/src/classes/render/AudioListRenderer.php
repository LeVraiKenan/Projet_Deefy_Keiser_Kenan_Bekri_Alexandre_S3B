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
        $res = '<html><body>';
        $res = $res .''.$this->list->getName();
        for($i = 0; $i < $this->list->getnbTracks(); $i ++) {
            $temp = new AudioTrackRenderer($this->list->getTracks()[$i]);
            $res = $res.'</br>'.$temp->render(0);
        }
        $res = $res.'</br>'.$this->list->getnbTracks().','.$this->list->getTotalDuree().'</body></html>';
        return $res;
    }
}