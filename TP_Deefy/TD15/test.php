<?php

use iutnc\deefy\repository\DeefyRepository;

require_once 'src/classes/repository/DeefyRepository.php';

DeefyRepository::setConfig('db.config.ini');
$r = DeefyRepository::getInstance();

echo "Connexion OK";