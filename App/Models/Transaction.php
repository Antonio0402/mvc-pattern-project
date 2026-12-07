<?php

namespace App\Models;

use App\Framework\Model;

class Transaction extends Model
{
    public function __construct(private Database $db)
    {
    }

    public function getTransactionData(): array
    {
        $transactions = $this->db->readRows([$this, 'extractTransaction']);

        return [
            'transactions' => $transactions,
            'totals' => $this->calculateTotals($transactions),
        ];
    }

    public function findTransaction(string $id, string $type = 'slug'): ?array
    {
        if ($id === '') {
            return null;
        }

        foreach ($this->db->readRows([$this, 'extractTransaction']) as $item) {
            $checkNumber = (string) ($item['checkNumber'] ?? '');
            if ($checkNumber === '') {
                continue;
            }

            $candidate = $type === 'slug'
                ? $this->getNameOfTransaction($checkNumber)
                : $checkNumber;

            if ($candidate === $id) {
                return $item;
            }
        }

        return null;
    }

    public function insertTransaction(array $transaction): string|false
    {
        $this->errors = [];
        $this->validate($transaction);
        if ($this->errors) {
            return false;
        }

        $rowData = $this->sanitizeTransaction($transaction);
        if (! $this->db->appendRow($rowData)) {
            return false;
        }

        return $this->getNameOfTransaction((string) ($transaction['checkNumber'] ?? ''));
    }

    public function updateTransaction(string $checkNumber, array $transaction): array|false
    {
        $this->errors = [];
        $this->validate($transaction);
        if ($this->errors || $checkNumber === '') {
            return false;
        }

        $rowData = $this->sanitizeTransaction($transaction);
        $updated = false;

        $ok = $this->db->rewriteRows(function (array $row) use ($checkNumber, $rowData, &$updated) {
            if (! $updated && ($row[1] ?? '') === $checkNumber) {
                $updated = true;
                return $rowData;
            }

            return $row;
        });

        return ($ok && $updated) ? $this->extractTransaction($rowData) : false;
    }

    public function deleteTransaction(string $checkNumber): bool
    {
        if ($checkNumber === '') {
            return false;
        }

        $deleted = false;

        $ok = $this->db->rewriteRows(function (array $row) use ($checkNumber, &$deleted) {
            if (! $deleted && ($row[1] ?? '') === $checkNumber) {
                $deleted = true;
                return null;
            }

            return $row;
        });

        return $ok && $deleted;
    }

    public function getNameOfTransaction(string $checkNumber): string
    {
        return strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $checkNumber), '-'));
    }

    public function extractTransaction(array $transactionRow): array
    {
        [
            $date,
            $checkNumber,
            $description,
            $amount,
        ] = $transactionRow;

        $amount = floatval(str_replace(['$', ','], '', (string) $amount));

        return [
            'date'        => $date,
            'checkNumber' => $checkNumber,
            'description' => $description,
            'amount'      => $amount,
        ];
    }

    public function calculateTotals(array $transactions): array
    {
        $totals = ['netTotal' => 0, 'totalIncome' => 0, 'totalExpenses' => 0];

        foreach ($transactions as $transaction) {
            $totals['netTotal'] += $transaction['amount'];
            if ($transaction['amount'] >= 0) {
                $totals['totalIncome'] += $transaction['amount'];
            } else {
                $totals['totalExpenses'] += $transaction['amount'];
            }
        }

        return $totals;
    }

    public function sanitizeTransaction(array $transaction): array
    {
        return [
            $transaction['date'] ?? '',
            $transaction['checkNumber'] ?? '',
            $transaction['description'] ?? '',
            $transaction['amount'] ?? 0,
        ];
    }

    protected function validate(array $value): void
    {
        $date = trim((string) ($value['date'] ?? ''));
        $description = trim((string) ($value['description'] ?? ''));
        $amount = trim((string) ($value['amount'] ?? ''));
        $checkNumber = trim((string) ($value['checkNumber'] ?? ''));

        if ($date === '') {
            $this->addError('date', 'Date is required.');
        } elseif (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $this->addError('date', 'Date must be valid.');
        } else {
            [$year, $month, $day] = array_map('intval', explode('-', $date));
            if (! checkdate($month, $day, $year)) {
                $this->addError('date', 'Date must be valid.');
            }
        }

        if ($checkNumber !== '' && ! ctype_digit($checkNumber)) {
            $this->addError('checkNumber', 'Check number must contain only digits.');
        }

        if ($description === '') {
            $this->addError('description', 'Description is required.');
        }

        if ($amount === '') {
            $this->addError('amount', 'Amount is required.');
        } elseif (! is_numeric($amount)) {
            $this->addError('amount', 'Amount must be a number.');
        }
    }
}
