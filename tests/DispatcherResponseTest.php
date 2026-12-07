<?php

declare(strict_types=1);

use App\Framework\Container;
use App\Framework\Controller;
use App\Framework\Dispatcher;
use App\Framework\PHPViewTemplate;
use App\Framework\Request;
use App\Framework\Response;
use App\Framework\Routes;
use App\Framework\TemplateViewerInterface;

$root = dirname(__DIR__) . DIRECTORY_SEPARATOR;
define('APP_PATH', $root . 'App' . DIRECTORY_SEPARATOR);
define('MODELS_PATH', APP_PATH . 'Models' . DIRECTORY_SEPARATOR);
define('DATA_PATH', MODELS_PATH . 'data' . DIRECTORY_SEPARATOR);
define('VIEWS_PATH', $root . 'views' . DIRECTORY_SEPARATOR);
define('CONFIG_PATH', $root . 'config' . DIRECTORY_SEPARATOR);

spl_autoload_register(function (string $class): void {
    $relative = preg_replace('/^App\\\\/', '', $class);
    $file = APP_PATH . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

$container = new Container();
$container->set(TemplateViewerInterface::class, fn() => new PHPViewTemplate());

$routes = new Routes();
$routes->get('/', ['controller' => 'home', 'action' => 'index']);
$routes->get('admin/{controller}/{action}', ['namespace' => 'Admin']);

$dispatcher = new Dispatcher($routes, $container);
$makeRequest = fn(string $uri, string $method = 'GET') => new Request($uri, $method, [], [], [], [], []);

// 1. Home::index() returns rendered Response (and can be dispatched twice without require_once dropping output)
$homeFirst = $dispatcher->dispatch($makeRequest('/'));
$homeSecond = $dispatcher->dispatch($makeRequest('/'));
assert($homeFirst instanceof Response);
assert($homeFirst->getStatusCode() === 200);
assert(str_contains($homeFirst->getBody(), 'Welcome to the Transaction Project'));
assert($homeSecond->getBody() === $homeFirst->getBody());

// 2. Admin\Home::index() returns Response via Controller base class
$adminResponse = $dispatcher->dispatch($makeRequest('/admin/home/index'));
assert($adminResponse instanceof Response);
assert($adminResponse->getStatusCode() === 200);
assert($adminResponse->getBody() === 'This is the Admin Home controller');

// 3. Controller::view() and Controller::redirect() produce testable Response without echo or exit()
$stubController = new class extends Controller {
    public function showView(): Response
    {
        return $this->view('Home/home.php');
    }

    public function goElsewhere(): Response
    {
        return $this->redirect('/transactions/index');
    }
};
$stubController->setRequest($makeRequest('/'));
$stubController->setView(new PHPViewTemplate());
$stubController->setResponse(new Response());

$viewResponse = $stubController->showView();
assert($viewResponse->getStatusCode() === 200);
assert(str_contains($viewResponse->getBody(), 'View Transactions'));

$stubController->setResponse(new Response());
$redirectResponse = $stubController->goElsewhere();
assert($redirectResponse->getStatusCode() === 302);
assert($redirectResponse->getHeaders() === ['Location: /transactions/index']);
assert($redirectResponse->getBody() === '');

echo "DispatcherResponseTest passed\n";
