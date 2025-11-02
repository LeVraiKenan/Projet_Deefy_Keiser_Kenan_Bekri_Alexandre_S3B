<?php
require_once 'src/classes/dispatch/Dispatcher.php';
require_once 'src/classes/action/DefaultAction.php';
require_once 'src/classes/action/DisplayPlaylistAction.php';
require_once 'src/classes/action/AddPlaylistAction.php';
require_once 'src/classes/action/AddPodcastTrackAction.php';
require_once 'src/classes/action/AddUserAction.php';

use iutnc\deefy\dispatch\Dispatcher;

$dispatcher = new Dispatcher();
$dispatcher->run();