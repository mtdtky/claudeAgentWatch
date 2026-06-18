<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Facades\Http;

class GitHubService
{
    private string $token;

    public function __construct()
    {
        $this->token = config('services.github.token', '');
    }

    public function getIssues(Project $project): array
    {
        if (!$project->github_repo) {
            return ['issues' => [], 'error' => 'No GitHub repo configured'];
        }

        $headers = ['Accept' => 'application/vnd.github+json'];
        if ($this->token) {
            $headers['Authorization'] = "Bearer {$this->token}";
        }

        $response = Http::withHeaders($headers)
            ->get("https://api.github.com/repos/{$project->github_repo}/issues", [
                'state'    => 'all',
                'per_page' => 50,
            ]);

        if (!$response->successful()) {
            return ['issues' => [], 'error' => "GitHub API error: {$response->status()}"];
        }

        $issues = collect($response->json())->map(fn($i) => [
            'number' => $i['number'],
            'title'  => $i['title'],
            'state'  => $i['state'],
            'labels' => collect($i['labels'])->pluck('name')->all(),
            'url'    => $i['html_url'],
        ])->all();

        return ['issues' => $issues];
    }
}
