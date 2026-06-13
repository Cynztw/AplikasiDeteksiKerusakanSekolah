<?php
/**
 * Database Class with PDO
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Utils;

class Database
{
    private static $instance = null;
    private $pdo;
    private $driver;
    private $dbConfig;

    public function __construct()
    {
        $dbConfig = require dirname(dirname(__DIR__)) . '/config/database.php';
        $this->driver = DB_DRIVER;
        $this->dbConfig = $dbConfig[$this->driver];
        
        $this->connect();
    }

    /**
     * Get singleton instance
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Connect to database
     */
    private function connect()
    {
        try {
            if ($this->driver === 'mysql') {
                $dsn = sprintf(
                    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                    $this->dbConfig['host'],
                    $this->dbConfig['port'],
                    $this->dbConfig['database'],
                    $this->dbConfig['charset']
                );
            } else if ($this->driver === 'pgsql') {
                $dsn = sprintf(
                    'pgsql:host=%s;port=%d;dbname=%s',
                    $this->dbConfig['host'],
                    $this->dbConfig['port'],
                    $this->dbConfig['database']
                );
            }

            $this->pdo = new \PDO(
                $dsn,
                $this->dbConfig['username'],
                $this->dbConfig['password'],
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                    \PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (\PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }

    /**
     * Get PDO instance
     */
    public function getPdo()
    {
        return $this->pdo;
    }

    /**
     * Execute query
     */
    public function query($sql, $params = [])
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (\PDOException $e) {
            throw new \Exception('Query error: ' . $e->getMessage());
        }
    }

    /**
     * Get single row
     */
    public function queryOne($sql, $params = [])
    {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }

    /**
     * Get all rows
     */
    public function queryAll($sql, $params = [])
    {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }

    /**
     * Insert data
     */
    public function insert($table, $data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(array_values($data));
            return $this->pdo->lastInsertId();
        } catch (\PDOException $e) {
            throw new \Exception('Insert error: ' . $e->getMessage());
        }
    }

    /**
     * Update data
     */
    public function update($table, $data, $where, $params = [])
    {
        $set = implode(', ', array_map(fn($key) => "{$key} = ?", array_keys($data)));
        $sql = "UPDATE {$table} SET {$set} WHERE {$where}";
        
        $values = array_merge(array_values($data), $params);
        
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($values);
            return $stmt->rowCount();
        } catch (\PDOException $e) {
            throw new \Exception('Update error: ' . $e->getMessage());
        }
    }

    /**
     * Delete data
     */
    public function delete($table, $where, $params = [])
    {
        $sql = "DELETE FROM {$table} WHERE {$where}";
        
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (\PDOException $e) {
            throw new \Exception('Delete error: ' . $e->getMessage());
        }
    }

    /**
     * Count rows
     */
    public function count($table, $where = '', $params = [])
    {
        $sql = "SELECT COUNT(*) as count FROM {$table}";
        if (!empty($where)) {
            $sql .= " WHERE {$where}";
        }
        
        $result = $this->queryOne($sql, $params);
        return (int)$result['count'];
    }

    /**
     * Begin transaction
     */
    public function beginTransaction()
    {
        $this->pdo->beginTransaction();
    }

    /**
     * Commit transaction
     */
    public function commit()
    {
        $this->pdo->commit();
    }

    /**
     * Rollback transaction
     */
    public function rollback()
    {
        $this->pdo->rollBack();
    }

    /**
     * Close connection
     */
    public function closeConnection()
    {
        $this->pdo = null;
    }
}
