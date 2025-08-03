<?php
require_once __DIR__ . '/../models/Task.php';

class TaskController {
    private $task;

    public function __construct() {
        $this->task = new Task();
    }

    public function index($status = null) {
        $tasks = $this->task->getAll($status);
        return $tasks ?: ['message' => 'No tasks found'];
    }

    public function show($id) {
        $task = $this->task->getById($id);
        return $task ?: ['error' => 'Task not found'];
    }

    public function store($data) {
        if (empty($data['title']) || strlen($data['title']) > 255) {
            return ['error' => 'Title is required and must be under 255 characters'];
        }
        if (isset($data['status']) && !in_array($data['status'], ['pending', 'in-progress', 'completed'])) {
            return ['error' => 'Invalid status'];
        }
        $description = $data['description'] ?? '';
        $success = $this->task->create($data['title'], $description);
        return $success ? ['message' => 'Task created'] : ['error' => 'Failed to create task'];
    }

    public function update($id, $data) {
        if (!is_numeric($id) || $id <= 0) {
            return ['error' => 'Invalid task ID'];
        }
        if (empty($data['title']) || strlen($data['title']) > 255) {
            return ['error' => 'Title is required and must be under 255 characters'];
        }
        if (isset($data['status']) && !in_array($data['status'], ['pending', 'in-progress', 'completed'])) {
            return ['error' => 'Invalid status'];
        }
        $description = $data['description'] ?? '';
        $status = $data['status'] ?? 'pending';
        $success = $this->task->update($id, $data['title'], $description, $status);
        return $success ? ['message' => 'Task updated'] : ['error' => 'Failed to update task'];
    }

    public function delete($id) {
        if (!is_numeric($id) || $id <= 0) {
            return ['error' => 'Invalid task ID'];
        }
        $success = $this->task->delete($id);
        return $success ? ['message' => 'Task deleted'] : ['error' => 'Failed to delete task'];
    }

    public function deleteAll() {
        $success = $this->task->deleteAll();
        return $success ? ['message' => 'All tasks deleted'] : ['error' => 'Failed to delete tasks'];
    }
}
