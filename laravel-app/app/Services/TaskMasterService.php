<?php

namespace App\Services;

use App\Models\Project;

class TaskMasterService
{
    public function getTasks(Project $project): array
    {
        $path = rtrim($project->root_path, '/') . '/.taskmaster/tasks/tasks.json';

        if (!file_exists($path)) {
            return ['tasks' => [], 'error' => 'tasks.json not found'];
        }

        $json = json_decode(file_get_contents($path), true);

        if (!$json) {
            return ['tasks' => [], 'error' => 'Invalid tasks.json'];
        }

        $tasks = $json['master']['tasks'] ?? [];

        $summary = [
            'total'       => count($tasks),
            'pending'     => 0,
            'in_progress' => 0,
            'done'        => 0,
            'failed'      => 0,
        ];

        foreach ($tasks as &$task) {
            $status = $task['status'] ?? 'pending';
            if (isset($summary[$status])) {
                $summary[$status]++;
            }
        }

        return ['tasks' => $tasks, 'summary' => $summary];
    }
}
