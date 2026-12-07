<?php

$dotenv = new App\Framework\Dotenv();
$dotenv->load(defined('CONFIG_PATH') ? CONFIG_PATH . '.env' : '.env');
$container = new App\Framework\Container();

$container->set(App\Models\Database::class, function () {
    return new App\Models\Database(DATA_PATH . 'transactions.csv');
});

$container->set(App\Framework\TemplateViewerInterface::class, function () {
    return new App\Framework\PHPViewTemplate();
});

return $container;
