<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HookController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'project' => 'required|string',
            'event'   => 'required|string',
            'tool'    => 'nullable|string',
            'input'   => 'nullable',
            'output'  => 'nullable',
            'error'   => 'nullable|string',
        ]);

        $project = Project::firstOrCreate(
            ['name' => $data['project']],
            ['root_path' => '', 'status' => 'idle']
        );

        $type = $this->resolveEventType($data);
        $summary = $this->buildSummary($data);

        Event::create([
            'project_id'  => $project->id,
            'type'        => $type,
            'tool_name'   => $data['tool'] ?? null,
            'summary'     => $summary,
            'payload'     => $data,
            'occurred_at' => now(),
        ]);

        $project->last_activity_at = now();
        $project->refreshStatus();
        $project->save();

        return response()->json(['ok' => true]);
    }

    private function resolveEventType(array $data): string
    {
        if (!empty($data['error'])) {
            return 'error';
        }

        if (($data['event'] ?? '') === 'Stop') {
            return 'stop';
        }

        $tool = strtolower($data['tool'] ?? '');

        return match (true) {
            str_contains($tool, 'edit')  => 'file_edit',
            str_contains($tool, 'write') => 'file_create',
            str_contains($tool, 'bash')  => 'bash_exec',
            default                      => 'other',
        };
    }

    private function buildSummary(array $data): string
    {
        $event = $data['event'] ?? '';
        $tool  = $data['tool'] ?? '';
        $input = $data['input'] ?? [];

        if ($event === 'Stop') {
            return 'Claude Code stopped';
        }

        if (!$tool) {
            return $event;
        }

        if (is_array($input)) {
            $path = $input['file_path'] ?? $input['command'] ?? '';
            if ($path) {
                return "{$tool}: {$path}";
            }
        }

        return $tool;
    }
}
