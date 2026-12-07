<?php

namespace App\Framework;

abstract class Model
{
    protected array $errors = [];

    protected function addError(string $field, string $message): void
    {
        $this->errors[$field] = $message;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    protected function validate(array $value): void
    {
    }
}
