<?php

require __DIR__ . '/../vendor/autoload.php';

use DI\ContainerBuilder;
use Slim\Factory\AppFactory;
use Api\Database\MysqlDatabase;
use Api\Server\Server;

$builder = new ContainerBuilder();
$builder->useAutowiring(true);

$mysqlDatabase = new MysqlDatabase([
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'user' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASSWORD') ?: '',
    'database' => getenv('DB_NAME') ?: 'condominio_db',
    'port' => (int) (getenv('DB_PORT') ?: 3306),
]);

$container = $builder->build();
$container->set(MysqlDatabase::class, $mysqlDatabase);

AppFactory::setContainer($container);
$app = AppFactory::create();
$container->set(\Slim\App::class, $app);

$server = $container->get(Server::class);
$server->run();
