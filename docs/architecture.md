# Agent Watch - アーキテクチャ設計

## システム構成

```
[Claude Code] --hook--> [Agent Watch API] ---> [MySQL]
                              |
                         [Laravel App]
                              |
                    [Blade + TailwindCSS]
                              |
                       [ブラウザ / スマホ]
```

## 技術スタック

| 層 | 技術 |
|----|------|
| Backend | Laravel 12 / PHP 8.4 |
| Frontend | Blade + TailwindCSS |
| DB | MySQL 8.0 |
| Web Server | 開発: `php artisan serve` / 本番: nginx+php-fpm |

## ディレクトリ構成

```
agent-watch/              # Laravelプロジェクトルート
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ProjectController.php   # プロジェクト一覧・詳細
│   │   │   ├── EventController.php     # イベントログ
│   │   │   └── Api/
│   │   │       ├── HookController.php  # Claude Code hooks受信
│   │   │       ├── TaskController.php  # task-master情報
│   │   │       └── IssueController.php # GitHub Issue情報
│   │   └── Requests/
│   │       └── HookRequest.php
│   ├── Models/
│   │   ├── Project.php
│   │   └── Event.php
│   └── Services/
│       ├── TaskMasterService.php    # task-master JSONファイル読み取り
│       └── GitHubService.php       # GitHub API呼び出し
├── resources/
│   └── views/
│       ├── layouts/app.blade.php
│       ├── projects/
│       │   ├── index.blade.php      # プロジェクト一覧
│       │   ├── show.blade.php       # プロジェクト詳細
│       │   └── events.blade.php     # イベントログ
│       └── components/
│           ├── status-badge.blade.php
│           └── event-item.blade.php
└── routes/
    ├── web.php
    └── api.php
```

## データフロー

### Claude Code → Agent Watch (Hook経由)

1. Claude Codeがツール実行 (Edit/Bash等)
2. Claude Code settingsのhookがcurlでPOST `/api/hooks`
3. `HookController`がリクエストを受信・バリデーション
4. Eventレコードに保存 (project_id, type, payload)
5. Projectの`last_activity_at`を更新

### task-master情報の取得

task-masterはプロジェクトのローカルファイルにタスクを保存する。
MVPではAgentWatchサーバーとClaude Codeが同一マシンであることを前提に、
`.taskmaster/tasks/tasks.json` を直接読み取る方式を採用する。

プロジェクト登録時にルートパスを保存し、APIリクエスト時に読み取る。

### GitHub Issue情報の取得

GitHub CLI (`gh`) またはGitHub REST API v3を使用。
Projectモデルにgithub_repo (owner/repo形式) を保持し、
APIリクエスト時にIssue一覧を取得する。

MVPではキャッシュなし・リクエストごとにAPI呼び出し。
(GitHub APIのレート制限: 認証済み5000req/h)

## Claude Code Hook設定

各プロジェクトの `.claude/settings.json` に以下を追加:

```json
{
  "hooks": {
    "PostToolUse": [
      {
        "matcher": "",
        "hooks": [
          {
            "type": "command",
            "command": "curl -s -X POST http://localhost:8000/api/hooks -H 'Content-Type: application/json' -d '{\"project\":\"PROJECT_NAME\",\"event\":\"PostToolUse\",\"tool\":\"$CLAUDE_TOOL_NAME\",\"input\":$CLAUDE_TOOL_INPUT}'"
          }
        ]
      }
    ],
    "Stop": [
      {
        "matcher": "",
        "hooks": [
          {
            "type": "command",
            "command": "curl -s -X POST http://localhost:8000/api/hooks -H 'Content-Type: application/json' -d '{\"project\":\"PROJECT_NAME\",\"event\":\"Stop\"}'"
          }
        ]
      }
    ]
  }
}
```

## リアルタイム更新

MVPではポーリング方式を採用する (WebSocketは不要)。
- プロジェクト詳細画面: 10秒ごとにページリロード or fetch
- Blade + Alpine.jsの軽量なポーリングで実装

## セキュリティ考慮事項 (MVP)

- 認証なし (ローカル環境での使用を想定)
- Hook受信エンドポイントはプロジェクト名で識別 (トークン認証はv2以降)
- GitHub tokenは環境変数 `.env` で管理
