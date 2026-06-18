# Claude Agent Watch

Claude Code の作業状況をリアルタイムで可視化するダッシュボード。

## 機能

- プロジェクト一覧とステータス (active / idle / error)
- Claude Code Hookイベントのリアルタイム受信・記録
- task-master タスク進捗表示
- GitHub Issue 連携

## 技術スタック

- Laravel 12 / PHP 8.3+
- MySQL 8.0
- Blade + TailwindCSS v4

## セットアップ

```bash
cd laravel-app
cp .env.example .env
# .env を編集: DB_*, GITHUB_TOKEN を設定

composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install && npm run build
php artisan serve --port=8080
```

ブラウザで http://localhost:8080 を開く。

## Claude Code Hook設定

監視したいプロジェクトの `.claude/settings.json` に追加:

```json
{
  "hooks": {
    "PostToolUse": [
      {
        "matcher": "",
        "hooks": [
          {
            "type": "command",
            "command": "curl -s -X POST http://localhost:8080/api/hooks -H 'Content-Type: application/json' -d '{\"project\":\"YOUR_PROJECT_NAME\",\"event\":\"PostToolUse\"}' > /dev/null 2>&1 || true"
          }
        ]
      }
    ]
  }
}
```

## ドキュメント

- [要件定義](docs/requirements.md)
- [アーキテクチャ](docs/architecture.md)
- [DB設計](docs/database.md)
- [手動テスト記録](docs/manual-test.md)
