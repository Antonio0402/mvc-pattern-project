<?php

namespace App\Controllers;

use App\Models\Transaction as TransactionModel;
use App\Models\Database;
use App\Framework\Controller;
use App\Framework\Response;

class Transactions extends Controller
{
    private static ?TransactionModel $transactionModel = null;
    private $data = null;


    public function __construct(
    ) {
        if (self::$transactionModel === null) {
            self::$transactionModel = new TransactionModel(new Database(DATA_PATH . 'transactions.csv'));
        }

        $this->data = self::$transactionModel->getTransactionData();
    }

    public function index(): Response
    {
        // require_once APP_PATH . 'models/transaction.php';
        $transactions = $this->data['transactions'];
        $total = $this->data['total'];

        extract($transactions, EXTR_SKIP);
        extract($total, EXTR_SKIP);

        return $this->view('Transaction/show.mvc.php', [
            'transactions' => $transactions,
            'total' => $total
        ]);
    }
    public function show(string $slug): Response
    {
        $currentTransaction = $this->getTransaction($slug);

        return $this->view('Transaction/slug.mvc.php', [
            'currentTransaction' => $currentTransaction
        ]);
    }

    public function showPage(string $title, int $id, string $page): Response
    {
        return $this->response->setBody('This page include data from ' . "{$title}, {$id}, and {$page}");
    }

    public function update(): Response
    {
        $transaction = self::$transactionModel->updateTransaction($row);
        $extractedTransaction = self::$transactionModel->extractTransaction($transaction);
        $itemSlug = self::$transactionModel->getNameOfTransaction($extractedTransaction['checkNumber']);
        if ($transaction) {
            return $this->redirect("/transactions/{$itemSlug}");
        }

        $errors = self::$transactionModel->getErrors();

        return $this->view('Transaction/edit.mvc.php', [
            'transaction' => $extractedTransaction,
            'errors' => $errors,
            'btnText' => 'Save',
            'slug' => $itemSlug
        ]);
    }

    public function insert(): Response
    {
        $row = $this->request->post;

        $transaction = self::$transactionModel->insertTransaction($row);

        if ($transaction) {
            $itemSlug = self::$transactionModel->getNameOfTransaction($transaction['checkNumber']);
            return $this->redirect("/transactions/{$itemSlug}");
        }

        $errors = self::$transactionModel->getErrors();

        return $this->view('Transaction/new.mvc.php', [
            'transaction' => $transaction,
            'errors' => $errors,
            'btnText' => 'Create'
        ]);
    }
    public function edit(string $id): Response
    {
        $transaction = $this->getTransaction($id, 'checkNumber');

        $itemSlug = self::$transactionModel->getNameOfTransaction($transaction['checkNumber']);

        return $this->view('Transaction/edit.mvc.php', [
            'transaction' => $transaction,
            'btnText' => 'Save',
            'slug' => $itemSlug
        ]);
    }

    public function delete(string $id): Response
    {

        $transaction = $this->getTransaction($id, 'checkNumber');

        $itemSlug = self::$transactionModel->getNameOfTransaction($transaction['checkNumber']);

        return $this->view('Transaction/delete.mvc.php', [
            'id' => $id,
            'slug' => $itemSlug
        ]);

    }

    public function destroy(string $id): Response
    {

        $row = $this->getTransaction($id, 'checkNumber');

        $deletedTransaction = self::$transactionModel->deleteTransaction($row);
        // if (!$deletedTransaction) {
        //     throw new PageNotFoundException("404 Not Found on route of {$id}");
        //     exit();
        // }
        return $this->redirect('/transactions/show');
    }

    private function getTransaction(string $id, $type = 'slug')
    {

        $transaction = [];
        if ($type = 'slug') {
            if (empty($this->$data) && ! empty($id)) {
                foreach ($data['transactions'] as $item) {
                    $itemCheckID = getIdByType($type);
                    if ($itemCheckID === $id) {
                        $transaction = $item;
                        break;
                    }
                }
            }
        }

        if (empty($transaction)) {
            throw new PageNotFoundException("404 Not Found on route of {$id}");
        }

    }

    private function getIdByType($type)
    {
        return match($type) {
            "slug" => strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $item['checkNumber']), '-')),
            default => $item['checkNumber']
        };
    }
}
