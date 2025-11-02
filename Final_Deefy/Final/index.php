<?php
require_once 'src/classes/dispatch/Dispatcher.php';
require_once 'src/classes/action/DefaultAction.php';
require_once 'src/classes/action/DisplayPlaylistAction.php';
require_once 'src/classes/action/AddPlaylistAction.php';
require_once 'src/classes/action/AddPodcastTrackAction.php';
require_once 'src/classes/action/AddUserAction.php';
require_once 'src/classes/action/DisplayPlaylistTracksAction.php';
require_once 'src/classes/action/LogoutUserAction.php';
require_once 'src/classes/repository/DeefyRepository.php';
require_once 'src/classes/action/SigninAction.php';
require_once 'src/classes/action/MyPlaylistsAction.php';
require_once 'src/classes/action/ToggleRenderModeAction.php';
require_once 'src/classes/action/SearchAction.php';
\iutnc\deefy\repository\DeefyRepository::setConfig('../../db.config.ini');

use iutnc\deefy\dispatch\Dispatcher;

$dispatcher = new Dispatcher();
$dispatcher->run();