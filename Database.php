<?php

declare(strict_types=1);

class Database
{
    private string $host = 'localhost';
    private string $username = 'root';
    private string $password = '';
    private string $dbName = 'crud_db';
    private \mysqli $connection;

    public function __construct()
    {
        $this->connection = new \mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->dbName
        );

        if ($this->connection->connect_error) {
            throw new \RuntimeException(
                'Database Connection Failed: ' . $this->connection->connect_error
            );
        }
    }

    public function getConnection(): \mysqli
    {
        return $this->connection;
    }
}
