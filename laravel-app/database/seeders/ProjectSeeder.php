<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::firstOrCreate(
            ['name' => 'claude-agent-watch'],
            [
                'root_path' => '/home/takuya/work/claude-agent-watch',
                'github_repo' => 'mtdtky/claude-agent-watch',
                'current_branch' => 'master',
                'status' => 'idle',
            ]
        );
    }
}
