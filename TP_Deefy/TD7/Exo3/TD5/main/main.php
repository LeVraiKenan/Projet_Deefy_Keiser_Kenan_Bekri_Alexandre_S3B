<?php
declare(strict_types=1);

// Inclusion de l'autoloader
require_once '../src/loader/Psr4ClassLoader.php';
$loader = new \loader\Psr4ClassLoader("iutnc\\deefy\\", "../src/classes");
$loader->register(); 

// Utilisation des classes
use iutnc\deefy\render\Renderer;
use iutnc\deefy\audio\tracks\AudioTrack;
use iutnc\deefy\render\AudioTrackRenderer;

// Création d'une piste audio réelle
$track = new AudioTrack('Bohemian Rhapsody', './BRM.mp3');
$track->setArtist('Queen');
$track->setGenre('Rock');
$track->setDuree(354);

// Création du renderer
$renderer = new AudioTrackRenderer();
$renderer->track = $track;

// Affichage HTML
echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Lecture Audio</title></head><body>';
echo '<h1>Piste Audio</h1>';
echo $renderer->render(1);
echo '</body></html>';