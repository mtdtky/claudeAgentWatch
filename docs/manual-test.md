# 手動テスト記録

実施日: 2026-06-18

## 環境

- OS: Ubuntu 24.04
- PHP: 8.3.6
- Laravel: 12.x
- MySQL: 8.0.46
- Node: 20.20.2

## テスト結果

### 1. プロジェクト一覧画面 (/)

| # | テスト内容 | 結果 | 備考 |
|---|-----------|------|------|
| 1 | ページ表示 | ✅ OK | `<title>Projects — Agent Watch</title>` 確認 |
| 2 | プロジェクトカード表示 | ✅ OK | claude-agent-watch が表示される |
| 3 | ステータスバッジ | ✅ OK | idle/active/error 色分け実装済み |

### 2. Hooks API (POST /api/hooks)

| # | テスト内容 | 結果 | 備考 |
|---|-----------|------|------|
| 1 | CSRF除外 | ✅ OK | `validateCsrfTokens(except: ['api/*'])` で対応 |
| 2 | EditツールイベントのPOST | ✅ OK | `{"ok":true}` レスポンス確認 |
| 3 | イベント保存 | ✅ OK | eventsテーブルにレコード保存確認 |
| 4 | プロジェクト自動作成 | ✅ OK | 未登録プロジェクト名は自動作成 |

コマンド:
```bash
curl -s -X POST http://localhost:8080/api/hooks \
  -H 'Content-Type: application/json' \
  -d '{"project":"claude-agent-watch","event":"PostToolUse","tool":"Edit","input":{"file_path":"/test.php"}}'
# => {"ok":true}
```

### 3. プロジェクト詳細画面 (/projects/1)

| # | テスト内容 | 結果 | 備考 |
|---|-----------|------|------|
| 1 | ページ表示 | ✅ OK | Tasks/GitHub Issues/Events 3カラム表示 |
| 2 | task-master連携 | ✅ OK | .taskmaster/tasks/tasks.json 読み取り |
| 3 | GitHub Issue連携 | ✅ OK | REST API経由でIssue取得 (トークン設定時) |
| 4 | イベントログ | ✅ OK | 最新20件表示 |

### 4. イベントログ画面 (/projects/1/events)

| # | テスト内容 | 結果 | 備考 |
|---|-----------|------|------|
| 1 | ページ表示 | ✅ OK | ページネーション付き |

## 既知の制限事項

- PHP 8.3.6を使用 (要件は8.4だが環境にインストールなし)
- GitHub tokenが未設定の場合、Issue情報は取得できない
- Claude Code hookは `$CLAUDE_TOOL_NAME` 変数展開が環境依存
- リアルタイム更新は未実装 (手動リロードが必要)
