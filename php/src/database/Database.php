<?php

class Database {
    private $pdo;

    // Initialize pdo
    public function __construct($dbPath) {
        try {
            $this->pdo = new PDO("sqlite:$dbPath");
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->initialize();
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    // Create a new table if first time
    private function initialize() {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS tasks (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                description TEXT,
                status TEXT DEFAULT 'pending',
                created_at TEXT NOT NULL DEFAULT current_timestamp,
                updated_at TEXT NOT NULL DEFAULT current_timestamp
            )
        ");
    }

    public function getPdo() {
        return $this->pdo;
    }
}
