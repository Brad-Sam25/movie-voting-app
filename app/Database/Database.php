<?php

class Database
{
    private $dsn;
    private $options;
    private $connection;

    public function __construct() {
        $this->dsn = sprintf(
            'mysql:host=db;dbname=%s;charset=utf8mb4',
            getenv('MYSQL_DATABASE')
        );
        $this->options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->connection = new PDO(
                $this->dsn,
                getenv('MYSQL_USER'),
                getenv('MYSQL_PASSWORD'),
                $this->options
            );
        } catch (PDOException $e) {
            error_log($e->getMessage());
            throw $e;
        }
    }

    public function getConnection() {
        return $this->connection;
    }

}