<?php

use Doctrine\Common\ClassLoader,
    Doctrine\ORM\Tools\Setup,
    Doctrine\ORM\EntityManager;

class Doctrine
{
    public $em;

    public function __construct()
    {
        // Load the database configuration from CodeIgniter
        $connection_options = array(
            'driver'        => 'pdo_mysql',
            'user'          => GTS_CONFIG_ENV['username'],
            'password'      => GTS_CONFIG_ENV['password'],
            'host'          => GTS_CONFIG_ENV['hostname'],
            'dbname'        => GTS_CONFIG_ENV['database'],
            'charset'       => GTS_CONFIG_ENV['char_set'],
            'driverOptions' => array(
                'charset'   => GTS_CONFIG_ENV['char_set'],
            ),
        );

        // With this configuration, your model files need to be in application/models/Entity
        // e.g. Creating a new Entity\User loads the class from application/models/Entity/User.php
        $models_namespace = 'Entities';
        $models_path = APPPATH . 'models';
        $proxies_dir = APPPATH . 'models/Proxies';
        $metadata_paths = array(APPPATH . 'models');

        $loader = new ClassLoader('Factories', 'application/models/');
        $loader->register();

        $loader = new ClassLoader('Services', 'application/models/');
        $loader->register();

        $loader = new ClassLoader($models_namespace, $models_path);
        $loader->register();

        // Set $dev_mode to TRUE to disable caching while you develop
        $config = Setup::createAnnotationMetadataConfiguration($metadata_paths, ENVIRONMENT == "development", $proxies_dir);

        if(isset(GTS_CONFIG_ENV['use_file_cache'])){
            // $cache = new \Doctrine\Common\Cache\FilesystemCache(APPPATH.'cache');
        } else {
            // $cache = new \Doctrine\Common\Cache\ArrayCache;
        }

        if(GTS_CONFIG_ENV['type'] === 'production'){
            $config->setAutoGenerateProxyClasses(false);
        } else {
            $config->setAutoGenerateProxyClasses(true);
        }
        
        // $config->setQueryCacheImpl($cache);
        // $config->setMetadataCacheImpl($cache);

        $this->em = EntityManager::create($connection_options, $config);
        $this->em->getConnection()->getConfiguration()->setSQLLogger(null);

    }
}
