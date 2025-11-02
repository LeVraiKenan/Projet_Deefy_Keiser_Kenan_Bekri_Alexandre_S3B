<?php

$playlist = [
    'nom' => "my personnal best of",
    'genre' => "rock", 
    'createur' => "john doe",
    'date' => "28-08-2022", 
    'nbpistes' => 56,
    'duree' => 10080,
    'pistes' => []
];

$piste1 = [
    'titre' => "Voices in car",
    'artiste' => "Camion", 
    'album' => "Je roule avant de tourner", 
    'annee' => 2093, 
    'genre' => "hetero", 
    'numero' => 468, 
    'duree' => 1067
];

$piste2 = [
    'titre' => "Vroum in bathroom",
    'artiste' => "Shampoing", 
    'album' => "L'eau dans le haut", 
    'annee' => 3450, 
    'genre' => "Binomial", 
    'numero' => 2, 
    'duree' => 10890
];

$piste3 = [
    'titre' => "Paf le piéton",
    'artiste' => "Ecrase", 
    'album' => "J'passe le permis", 
    'annee' => 6549, 
    'genre' => "Diesel", 
    'numero' => 6, 
    'duree' => 10
];

function display(iterable $pl) {
    echo "playlist : ".$pl['nom']." (".$pl['genre'].")</br>\npar ".$pl['createur']." le ".$pl['date']."</br>\n".$pl['nbpistes']." pistes pour une durée totale ".$pl['duree']." s";
    foreach ($pl['pistes'] as $key => $track) {
        echo "</br>\n$key - ";
        echo display_track($track);
    }

}

display($playlist);


function display_track(iterable $pte, int $param=1) {
    switch($param) {
        case 1 :
            echo $pte['titre']." - by ".$pte['artiste']." (from ".$pte['album'].")";
            break;
        case 2 :
            echo $pte['numero']."-".$pte['titre']." - by ".$pte['artiste']." (from ".$pte['album'].") - ".$pte['duree']."s";
            break;
        case 3 :
            echo $pte['numero']."-".$pte['titre']." - by ".$pte['artiste']." (from ".$pte['album'].", ".$pte['annee'].") - ".$pte['duree']."s : ".$pte['genre'];
            break;
    default:
            echo $pte['titre']." - by ".$pte['artiste']." (from ".$pte['album'].")";
    }
}

echo "</br>\n";
display_track($piste1);
echo "</br>\n";
display_track($piste2, 2);
echo "</br>\n";
display_track($piste3, 3);

function play_track(iterable $pte) {
    echo $pte['titre']."</br>\n";
    $time = 1;
    while ($time <= $pte['duree']) {
        echo $time.".";
        $time++;
    }
}

echo "</br>\n";
play_track($piste3);

function add_track(iterable $pl, iterable $pte): array {
    array_push($pl['pistes'], $pte);
    return $pl;
}

$newPlaylist = add_track($playlist, $piste2);
$newPlaylist = add_track($newPlaylist, $piste3);
echo "</br>\n";
play_track($newPlaylist['pistes'][0]);
echo "</br>\n";
display($newPlaylist);

function play(iterable $pl) {
    foreach ($pl['pistes'] as $key => $track) {
        echo "</br>\n$key - ";
        echo play_track($track);
    }
}

play($newPlaylist);

function remove_track(iterable $pl, int $n): array {
    unset($pl['pistes'][$n]);
    return $pl;
}

function pl_shuffle(iterable $pl): array {
    if (isset($pl['pistes']) && is_array($pl['pistes'])) {
        shuffle($pl['pistes']);
    } else {
        echo "La playlist ne contient aucune piste à mélanger.</br>\n";
    }
    return $pl;
}

echo "</br>\n";
$PlaylisteMelanger = pl_shuffle($newPlaylist);
display($PlaylisteMelanger);
echo "</br>\n";
$PlaylisteSupprimer = remove_track($newPlaylist, 1);
display($PlaylisteSupprimer);