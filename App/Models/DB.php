<?php

namespace App\Models;

use App\Framework\Config;
use PDO;

class DB
{
    private PDO $pdo;

    public function __construct(Config $config)
    {
        $defaultOptions = [
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        $dbConfig = $config->db;

        try {
            $this->pdo = new PDO(
                $dbConfig['driver'] . ':host=' . $dbConfig['host'] . ';dbname=' . $dbConfig['database'],
                $dbConfig['user'],
                $dbConfig['pass'],
                $dbConfig['options'] ?? $defaultOptions
            );
        } catch (\PDOException $e) {
            throw new \PDOException($e->getMessage(), (int) $e->getCode());
        }
    }

    public function __call(string $name, array $arguments)
    {
        return call_user_func_array([$this->pdo, $name], $arguments);
    }
}
