<?php

// require_once APP_PATH . 'Routes.php';

$routes = new App\Framework\Routes();
$routes->get("admin/{controller}/{action}", ["namespace" => 'Admin']);
$routes->get("{title}/{id:\d+}/{page:\w+}", ["controller" => "transactions", "action" => "showPage"]);
$routes->get("/transactions/{slug:[\w-]+}", ["controller" => "transactions", "action" => "show"]);

// $router->get("/{controller}/{id:\d+}/{action}");

$routes->get("/{controller}/{id:\d+}/show", ["action" => "show"]);
$routes->get("/{controller}/{id:\d+}/edit", ["action" => "edit"]);
$routes->get("/{controller}/{id:\d+}/update", ["action" => "update"]);
$routes->get("/{controller}/{id:\d+}/delete", ["action" => "delete"]);
$routes->post("/{controller}/{id:\d+}/destroy", ["action" => "destroy"]);



$routes->get('transactions/index', [ 'controller' => 'transactions', 'action' => 'index' ]);
$routes->get('/', [ 'controller' => 'home', 'action' => 'index' ]);
$routes->get('/{controller}/{action}', []);

return $routes;
