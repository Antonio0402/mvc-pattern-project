<?php

// $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
// $dotenv->load();

$dotenv = new App\Framework\Dotenv();
$dotenv->load(defined('CONFIG_PATH') ? CONFIG_PATH . '.env' : '.env');
$container = new App\Framework\Container();
$config = new App\Framework\Config($_ENV);

$container->set(App\Models\Database::class, function () {
    return new App\Models\Database(DATA_PATH . 'transactions.csv');
});

$container->set(App\Models\DB::class, function () use ($config) {
    return new App\Models\DB($config);
});


$container->set(App\Framework\TemplateViewerInterface::class, function () {
    return new App\Framework\PHPViewTemplate();
});


return $container;
