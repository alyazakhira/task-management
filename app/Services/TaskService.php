<?php
namespace App\Services;

use App\Models\Task;

class TaskService {
    public function createForUser(array $data, $userId) {
        $data['user_id'] = $userId;
        return Task::create($data);
    }

    public function updateTask(Task $task, array $data) {
        $task->update($data);
        return $task;
    }
}
