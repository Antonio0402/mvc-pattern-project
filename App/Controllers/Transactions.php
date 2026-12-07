<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Framework\Exceptions\PageNotFoundException;
use App\Framework\Response;
use App\Models\Transaction as TransactionModel;

class Transactions extends Controller
{
    public function __construct(private TransactionModel $transactionModel)
    {
    }

    public function index(): Response
    {
        $data = $this->transactionModel->getTransactionData();

        return $this->view('Transaction/show.mvc.php', [
            'transactions' => $data['transactions'],
            'totals' => $data['totals'],
        ]);
    }

    public function show(string $slug): Response
    {
        $currentTransaction = $this->getTransaction($slug);

        return $this->view('Transaction/slug.mvc.php', [
            'currentTransaction' => $currentTransaction,
        ]);
    }

    public function showPage(string $title, int $id, string $page): Response
    {
        return $this->response->setBody('This page include data from ' . "{$title}, {$id}, and {$page}");
    }

    public function update(string $id): Response
    {
        $row = $this->request->post;
        $updated = $this->transactionModel->updateTransaction($id, $row);

        if ($updated !== false) {
            $itemSlug = $this->transactionModel->getNameOfTransaction($updated['checkNumber']);
            return $this->redirect("/transactions/{$itemSlug}");
        }

        return $this->view('Transaction/edit.mvc.php', [
            'transaction' => $row,
            'errors' => $this->transactionModel->getErrors(),
            'btnText' => 'Save',
            'slug' => $this->transactionModel->getNameOfTransaction($id),
        ]);
    }

    public function insert(): Response
    {
        $row = $this->request->post;
        $slug = $this->transactionModel->insertTransaction($row);

        if ($slug !== false) {
            return $this->redirect("/transactions/{$slug}");
        }

        return $this->view('Transaction/new.mvc.php', [
            'transaction' => $row,
            'errors' => $this->transactionModel->getErrors(),
            'btnText' => 'Create',
        ]);
    }

    public function edit(string $id): Response
    {
        $transaction = $this->getTransaction($id, 'checkNumber');
        $itemSlug = $this->transactionModel->getNameOfTransaction($transaction['checkNumber']);

        return $this->view('Transaction/edit.mvc.php', [
            'transaction' => $transaction,
            'btnText' => 'Save',
            'slug' => $itemSlug,
        ]);
    }

    public function delete(string $id): Response
    {
        $transaction = $this->getTransaction($id, 'checkNumber');
        $itemSlug = $this->transactionModel->getNameOfTransaction($transaction['checkNumber']);

        return $this->view('Transaction/delete.mvc.php', [
            'id' => $id,
            'slug' => $itemSlug,
        ]);
    }

    public function destroy(string $id): Response
    {
        if (! $this->transactionModel->deleteTransaction($id)) {
            throw new PageNotFoundException("404 Not Found on route of {$id}");
        }

        return $this->redirect('/transactions/index');
    }

    private function getTransaction(string $id, string $type = 'slug'): array
    {
        $transaction = $this->transactionModel->findTransaction($id, $type);

        if ($transaction === null) {
            throw new PageNotFoundException("404 Not Found on route of {$id}");
        }

        return $transaction;
    }
}
