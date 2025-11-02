<?php

namespace iutnc\deefy\render;

use iutnc\deefy\audio\lists\AudioList;

class AudioListRenderer implements Renderer {

    public AudioList $list;

    public function __construct(AudioList $list) {
        $this->list = $list;
    }

    public function render(int $selector = 0): string {
        $res = '<html><body>';
        $res = $res .''.$this->list->__getName();
        for($i = 0; $i < $this->list->__getnbTracks(); $i ++) {
            $res = $res.'</br>'.$this->list->getTracks()[$i]->render(0);
        }
        $res = $res.'</br>'.$this->list->__getnbTracks().','.$this->list->__getTotalDuree().'</body></html>';
        return $res;
    }
}