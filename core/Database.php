<?php

require_once __DIR__ . '/../config/database.php';

class Database extends Dbh
{
    private static ?PDO $connection = null;

    /**
     * Get the database connection.
     */
    public static function connect(): PDO
    {
        if (self::$connection === null) {

            $database = new self();

            self::$connection = $database->createConnection();
        }

        return self::$connection;
    }

    /**
     * Execute a prepared SQL query.
     */
    public static function query($sql, $params = [])
    {
        if (!is_string($sql) || trim($sql) === '') {
            throw new InvalidArgumentException('SQL query must be a non-empty string.');
        }
        if (!is_array($params)) {
            throw new InvalidArgumentException('Query parameters must be an array.');
        }
        try {
            $stmt = self::connect()->prepare($sql);
            foreach ($params as $key => $value) {
                $parameter = is_int($key) ? $key + 1 : (str_starts_with((string) $key, ':') ? $key : ':' . $key);
                $type = match (true) {
                    is_int($value) => PDO::PARAM_INT,
                    is_bool($value) => PDO::PARAM_BOOL,
                    $value === null => PDO::PARAM_NULL,
                    default => PDO::PARAM_STR,
                };
                $stmt->bindValue($parameter, $value, $type);
            }
            $stmt->execute();
            return $stmt;
        } catch (PDOException $exception) {
            if (class_exists('ErrorHandler')) ErrorHandler::log('Database query failed.', $exception);
            throw new RuntimeException('The database operation could not be completed.', 0);
        }
    }

    /**
     * Fetch a single record.
     */
    public static function fetch($sql, $params = [])
    {
        return self::query($sql, $params)->fetch();
    }

    /**
     * Fetch multiple records.
     */
    public static function fetchAll($sql, $params = [])
    {
        return self::query($sql, $params)->fetchAll();
    }

    /**
     * Execute INSERT, UPDATE or DELETE.
     */
    public static function execute($sql, $params = [])
    {
        return self::query($sql, $params)->rowCount();
    }

    /**
     * Get the last inserted ID.
     */
    public static function lastInsertId()
    {
        return self::connect()->lastInsertId();
    }

    /**
     * Start a transaction.
     */
    public static function beginTransaction()
    {
        return self::connect()->beginTransaction();
    }

    /**
     * Commit a transaction.
     */
    public static function commit()
    {
        return self::connect()->commit();
    }

    /**
     * Rollback a transaction.
     */
    public static function rollback()
    {
        if (self::connect()->inTransaction()) {
            return self::connect()->rollBack();
        }

        return false;
    }

    /** Run a callback atomically and roll back if it throws. */
    public static function transaction(callable $callback)
    {
        self::beginTransaction();
        try {
            $result = $callback();
            self::commit();
            return $result;
        } catch (Throwable $exception) {
            self::rollback();
            throw $exception;
        }
    }

    /** Explicitly close the shared connection, useful in long-running workers. */
    public static function disconnect(): void
    {
        self::$connection = null;
    }
}
