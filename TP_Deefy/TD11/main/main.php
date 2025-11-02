<?php

declare(strict_types=1);

// Inclusion des classes
require_once '../src/classes/render/Renderer.php';
require_once '../src/classes/audio/tracks/AudioTrack.php';
require_once '../src/classes/render/AudioTrackRenderer.php';

use iutnc\deefy\render\Renderer;
use iutnc\deefy\audio\tracks\AudioTrack;
use iutnc\deefy\render\AudioTrackRenderer;

// Création d'une piste audio réelle
$track = new AudioTrack('Bohemina Rahpsody', './BRM.mp3');
$track->setArtist('Queen');
$track->setGenre('Rock');
$track->setDuree(354); // Durée en secondes

// Création du renderer
$renderer = new AudioTrackRenderer();
$renderer->track = $track; // Injection manuelle de la piste

// Affichage HTML
echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Lecture Audio</title></head><body>';
echo '<h1>Piste Audio</h1>';
echo $renderer->render(1); // Affichage en mode long
echo '</body></html>';