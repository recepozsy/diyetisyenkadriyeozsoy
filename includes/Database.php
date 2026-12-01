<?php

class Database {
    private $host;
    private $dbName;
    private $username;
    private $password;
    private $charset;
    private $pdo;

    public function __construct(
        $dbName = null,
        $username = null,
        $password = null,
        $host = null,
        $charset = 'utf8mb4'
    ) {
        // Load configuration
        $configPath = __DIR__ . '/config.php';
        if (file_exists($configPath)) {
            $config = require $configPath;
            $this->host = $host ?? $config['db_host'] ?? 'localhost';
            $this->dbName = $dbName ?? $config['db_name'] ?? '';
            $this->username = $username ?? $config['db_user'] ?? '';
            $this->password = $password ?? $config['db_pass'] ?? '';
            $this->charset = $charset ?? $config['db_charset'] ?? 'utf8mb4';
        } else {
            $this->host = $host ?? 'localhost';
            $this->dbName = $dbName ?? '';
            $this->username = $username ?? '';
            $this->password = $password ?? '';
            $this->charset = $charset ?? 'utf8mb4';
        }

        $this->connect();
    }

    private function connect() {
        if (empty($this->dbName) || empty($this->username)) {
            throw new Exception("Database connection failed: Missing credentials.");
        }

        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            // For security, you might want to log the exact error rather than outputting it directly
            throw new PDOException("Database connection failed: " . $e->getMessage(), (int)$e->getCode());
        }
    }

    public function getConnection() {
        return $this->pdo;
    }

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }

    public function fetch($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }
}
