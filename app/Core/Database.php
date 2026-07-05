<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static $instance = null;
    private $connection;
    private $config;

    private function __construct()
    {
        $this->config = require ROOT . '/config/database.php';
        $this->connect();
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function connect()
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $this->config['host'],
            $this->config['database'],
            $this->config['charset']
        );

        try {
            $this->connection = new PDO(
                $dsn,
                $this->config['username'],
                $this->config['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$this->config['charset']}",
                ]
            );
        } catch (PDOException $e) {
            error_log("[DB] Connection failed: " . $e->getMessage());
            throw new \RuntimeException('Ошибка подключения к базе данных');
        }
    }

    public function getConnection() { return $this->connection; }

    public function query($sql, $params = [])
    {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("[DB] Query error: " . $e->getMessage());
            throw new \RuntimeException('Ошибка запроса');
        }
    }

    public function fetch($sql, $params = []) { return $this->query($sql, $params)->fetch(); }
    public function fetchAll($sql, $params = []) { return $this->query($sql, $params)->fetchAll(); }
    public function fetchColumn($sql, $params = []) { return $this->query($sql, $params)->fetchColumn(); }

    public function insert($table, $data)
    {
        $columns = implode(', ', array_map(function($col) { return "`$col`"; }, array_keys($data)));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO `$table` ($columns) VALUES ($placeholders)";
        $this->query($sql, array_values($data));
        return (int) $this->connection->lastInsertId();
    }

    public function update($table, $data, $where, $whereParams = [])
    {
        $set = implode(', ', array_map(function($col) { return "`$col` = ?"; }, array_keys($data)));
        $sql = "UPDATE `$table` SET $set WHERE $where";
        $this->query($sql, array_merge(array_values($data), $whereParams));
    }

    public function delete($table, $where, $params = [])
    {
        $sql = "DELETE FROM `$table` WHERE $where";
        $this->query($sql, $params);
    }

    public function beginTransaction() { $this->connection->beginTransaction(); }
    public function commit() { $this->connection->commit(); }
    public function rollBack() { $this->connection->rollBack(); }

    private function __clone() {}
}
