<?php
/**
 * CLI Config file for the Doctrine2 CLI.
 */
use Doctrine\ORM\Tools\Console\ConsoleRunner;
//Do the bootstrap manually
define('GTS_CONFIG_ENV', parse_ini_file('.environment'));
define('APPPATH', dirname(__FILE__) . '/application/');
define('BASEPATH', APPPATH . '/../system/');
define('ENVIRONMENT', GTS_CONFIG_ENV['type']);

chdir(APPPATH);

require APPPATH . '/libraries/Doctrine.php';

require 'models/Services/Base.php';

// replace with mechanism to retrieve EntityManager in your app
$doctrine = new Doctrine();
$entityManager = $doctrine->em;

return ConsoleRunner::createHelperSet($entityManager);
