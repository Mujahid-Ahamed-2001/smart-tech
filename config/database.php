<?php

// Database connection configuration

class Dbh
{
    private $host;
    private $port;
    private $user;
    private $pwd;
    private $dbName;

    public function __construct()
    {
        $this->host = getenv('DB_HOST') ?: 'localhost';
        $this->port = getenv('DB_PORT') ?: '3307';
        $this->user = getenv('DB_USERNAME') ?: 'root';
        $this->pwd = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '';
        $this->dbName = getenv('DB_DATABASE') ?: 'smart_tech';
    }

    protected function createConnection()
    {
        try {

            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbName};charset=utf8mb4";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => false
            ];

            return new PDO(
                $dsn,
                $this->user,
                $this->pwd,
                $options
            );

        } catch (PDOException $e) {

            if (class_exists('ErrorHandler')) {
                ErrorHandler::log('Database connection failed.', $e);
            } else {
                error_log('Database connection failed.');
            }
            throw new RuntimeException(
                "Unable to connect to the database.",
                0
            );
        }
    }
}
