<?php

declare(strict_types=1);

use App\Controllers\Transactions;
use App\Framework\Container;
use App\Framework\Exceptions\PageNotFoundException;
use App\Framework\MVCViewTemplate;
use App\Framework\Request;
use App\Framework\Response;
use App\Framework\TemplateViewerInterface;
use App\Models\Database;
use App\Models\Transaction;

$root = dirname(__DIR__) . DIRECTORY_SEPARATOR;
define('APP_PATH', $root . 'App' . DIRECTORY_SEPARATOR);
define('MODELS_PATH', APP_PATH . 'Models' . DIRECTORY_SEPARATOR);
define('DATA_PATH', MODELS_PATH . 'data' . DIRECTORY_SEPARATOR);
define('VIEWS_PATH', $root . 'views' . DIRECTORY_SEPARATOR);
define('CONFIG_PATH', $root . 'config' . DIRECTORY_SEPARATOR);

require_once APP_PATH . 'helpers.php';

spl_autoload_register(function (string $class): void {
    $relative = preg_replace('/^App\\\\/', '', $class);
    $file = APP_PATH . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

$tempCsv = tempnam(sys_get_temp_dir(), 'tx_test_');
copy(DATA_PATH . 'transactions.csv', $tempCsv);

try {
    $container = new Container();
    $container->set(Database::class, fn() => new Database($tempCsv));
    $container->set(TemplateViewerInterface::class, fn() => new MVCViewTemplate());

    $makeController = function (array $post = []) use ($container): Transactions {
        /** @var Transactions $controller */
        $controller = $container->get(Transactions::class);
        $controller->setRequest(new Request('/transactions', 'POST', [], $post, [], [], []));
        $controller->setView($container->get(TemplateViewerInterface::class));
        $controller->setResponse(new Response());

        return $controller;
    };

    // 1. Header skipped: 25 data rows from transactions.csv
    $model = $container->get(Transaction::class);
    $initial = $model->getTransactionData();
    assert(count($initial['transactions']) === 25);

    // 2. index() renders Transactions table & totals cleanly
    $indexRes = $makeController()->index();
    assert($indexRes->getStatusCode() === 200);
    assert(str_contains($indexRes->getBody(), '<title>Transactions</title>'));
    assert(str_contains($indexRes->getBody(), 'Transaction 1'));
    assert(str_contains($indexRes->getBody(), '$150.43'));

    // 3. insert() validation failure renders errors in new.mvc.php without writing
    $badInsertRes = $makeController(['date' => 'bad', 'description' => '', 'amount' => 'abc'])->insert();
    assert($badInsertRes->getStatusCode() === 200);
    assert(str_contains($badInsertRes->getBody(), 'Date must be valid.'));
    assert(str_contains($badInsertRes->getBody(), 'Create Transaction'));
    assert(count($model->getTransactionData()['transactions']) === 25);

    // 4. insert() valid transaction appends row and redirects
    $insertRes = $makeController([
        'date' => '2026-12-07',
        'checkNumber' => '9999',
        'description' => 'Test Entry',
        'amount' => '123.45',
    ])->insert();
    assert($insertRes->getStatusCode() === 302);
    assert($insertRes->getHeaders() === ['Location: /transactions/9999']);
    assert(count($model->getTransactionData()['transactions']) === 26);

    // 5. show(), edit(), and delete() render expected HTML
    $showRes = $makeController()->show('9999');
    assert($showRes->getStatusCode() === 200);
    assert(str_contains($showRes->getBody(), 'Test Entry'));

    $editRes = $makeController()->edit('9999');
    assert($editRes->getStatusCode() === 200);
    assert(str_contains($editRes->getBody(), 'action="/transactions/9999/update"'));
    assert(str_contains($editRes->getBody(), 'Save Transaction'));

    $deleteRes = $makeController()->delete('9999');
    assert($deleteRes->getStatusCode() === 200);
    assert(str_contains($deleteRes->getBody(), 'type="submit"'));
    assert(str_contains($deleteRes->getBody(), 'href="/transactions/9999"'));

    // 6. update() rewrites matching row and preserves CSV header
    $updateRes = $makeController([
        'date' => '2026-12-08',
        'checkNumber' => '9999',
        'description' => 'Updated Entry',
        'amount' => '200.00',
    ])->update('9999');
    assert($updateRes->getStatusCode() === 302);
    $found = $model->findTransaction('9999', 'checkNumber');
    assert($found !== null && $found['description'] === 'Updated Entry' && $found['amount'] === 200.0);

    // 7. destroy() deletes row and returns 302
    $destroyRes = $makeController()->destroy('9999');
    assert($destroyRes->getStatusCode() === 302);
    assert($destroyRes->getHeaders() === ['Location: /transactions/index']);
    assert($model->findTransaction('9999', 'checkNumber') === null);
    assert(count($model->getTransactionData()['transactions']) === 25);

    // 8. Missing check number throws PageNotFoundException
    $threw404 = false;
    try {
        $makeController()->show('does-not-exist');
    } catch (PageNotFoundException) {
        $threw404 = true;
    }
    assert($threw404);

    echo "TransactionPersistenceTest passed\n";
} finally {
    if (file_exists($tempCsv)) {
        unlink($tempCsv);
    }
}
