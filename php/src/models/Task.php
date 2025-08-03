<?php
require_once __DIR__ . '/../database/Database.php';

class Task {
    private $pdo;
    private $dbPath = __DIR__ . '/tasks.db';

    public function __construct() {
        $db = new Database($this->dbPath);
        $this->pdo = $db->getPdo();
    }

    public function getAll($status = null) {
        if ($status) {
            $stmt = $this->pdo->prepare("SELECT * from tasks WHERE status = ?");
            $stmt->execute([$status]);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM tasks");
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($title, $description) {
        $stmt = $this->pdo->prepare("INSERT INTO tasks (title, description) VALUES (?, ?)");
        return $stmt->execute([$title, $description]);
    }

    public function update($id, $title, $description, $status) {
        $stmt = $this->pdo->prepare("UPDATE tasks SET title = ?, description = ?, status = ? WHERE id = ?");
        return $stmt->execute([$title, $description, $status, $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $success = $stmt->execute([$id]);
        if ($success) {
            $this->resetAutoIncrement();
        }
        return $success;
    }

    public function deleteAll() {
        $stmt = $this->pdo->prepare("DELETE FROM tasks");
        $success = $stmt->execute();
        if ($success) {
            $this->resetAutoIncrement();
        }
        return $success;
    }

    // Resets id value in proper instances
    private function resetAutoIncrement() {
        $countStmt = $this->pdo->query("SELECT COUNT(*) FROM tasks");
        $count = $countStmt->fetchColumn();
        if ($count === 0) {
            $this->pdo->exec("DELETE FROM sqlite_sequence WHERE name='tasks'");
        }
    }
}
