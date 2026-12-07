<?php

declare(strict_types=1);

use App\Framework\MVCViewTemplate;

$root = dirname(__DIR__) . DIRECTORY_SEPARATOR;
define('APP_PATH', $root . 'App' . DIRECTORY_SEPARATOR);
define('VIEWS_PATH', $root . 'views' . DIRECTORY_SEPARATOR);

require_once APP_PATH . 'helpers.php';
require_once APP_PATH . 'Framework' . DIRECTORY_SEPARATOR . 'TemplateViewerInterface.php';
require_once APP_PATH . 'Framework' . DIRECTORY_SEPARATOR . 'MVCViewTemplate.php';

assert(formatDollarAmount(1234.5) === '$1,234.50');
assert(formatDollarAmount(-42.1) === '-$42.10');

$viewer = new MVCViewTemplate();

// Plain PHP template works through MVCViewTemplate
$homeHtml = $viewer->render('Home/home.php');
assert(str_contains($homeHtml, 'Welcome to the Transaction Project'));

// XSS escaping in {{ ... }}
$escapedHtml = $viewer->render('Transaction/new.mvc.php', [
    'errors' => ['description' => '<script>alert(1)</script>'],
    'transaction' => ['description' => '"quoted"'],
    'btnText' => 'Create',
]);
assert(! str_contains($escapedHtml, '<script>'));
assert(str_contains($escapedHtml, '&lt;script&gt;alert(1)&lt;/script&gt;'));
assert(str_contains($escapedHtml, '&quot;quoted&quot;'));

echo "ViewTemplateTest passed\n";
