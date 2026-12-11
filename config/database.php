<?php

// Database connection
class Dbh
{
    private $host = "localhost";
    // private $port = "3306";
    private $port = "3307";
    private $user = "root";
    private $pwd = "";
    private $dbName = "smart_tech";
    // private $dbName = "smart_edge_next_edge";

    protected function connect()
    {
        try {
            $dsn = "mysql:host=" . $this->host .
                   ";port=" . $this->port .
                   ";dbname=" . $this->dbName .
                   ";charset=utf8mb4";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_PERSISTENT => true,
            ];

            $pdo = new PDO(
                $dsn,
                $this->user,
                $this->pwd,
                $options
            );

            return $pdo;

        } catch (PDOException $e) {
            // echo "Connection failed..." . $e->getMessage();
            return null;
        }
    }
}