# Agent Watch - データベース設計

## テーブル一覧

| テーブル名 | 概要 |
|-----------|------|
| projects | 監視対象プロジェクト |
| events | Claude Codeのイベントログ |

## テーブル定義

### projects

| カラム名 | 型 | NULL | デフォルト | 説明 |
|---------|-----|------|-----------|------|
| id | BIGINT UNSIGNED | NO | AUTO_INCREMENT | PK |
| name | VARCHAR(255) | NO | | プロジェクト名 |
| root_path | VARCHAR(1024) | NO | | プロジェクトのルートパス (task-masterファイル読み取り用) |
| github_repo | VARCHAR(255) | YES | NULL | GitHubリポジトリ (owner/repo形式) |
| current_branch | VARCHAR(255) | YES | NULL | 現在のgitブランチ |
| status | ENUM('active','idle','error') | NO | 'idle' | プロジェクトステータス |
| last_activity_at | TIMESTAMP | YES | NULL | 最後にイベントを受信した日時 |
| created_at | TIMESTAMP | YES | NULL | |
| updated_at | TIMESTAMP | YES | NULL | |

#### ステータス定義

| ステータス | 条件 |
|-----------|------|
| active | 最終イベントから5分以内 |
| idle | 最終イベントから5分超～1時間以内 |
| error | 直近イベントがerrorタイプ、またはStopイベント後1時間超 |

### events

| カラム名 | 型 | NULL | デフォルト | 説明 |
|---------|-----|------|-----------|------|
| id | BIGINT UNSIGNED | NO | AUTO_INCREMENT | PK |
| project_id | BIGINT UNSIGNED | NO | | FK → projects.id |
| type | VARCHAR(64) | NO | | イベント種別 |
| tool_name | VARCHAR(128) | YES | NULL | 実行されたツール名 |
| summary | VARCHAR(512) | YES | NULL | イベントの要約テキスト |
| payload | JSON | YES | NULL | フルペイロード (hookから受信したデータ) |
| occurred_at | TIMESTAMP | NO | CURRENT_TIMESTAMP | イベント発生日時 |
| created_at | TIMESTAMP | YES | NULL | |

#### type の値

| 値 | 説明 |
|----|------|
| file_edit | ファイル編集 (Editツール) |
| file_create | ファイル作成 (Writeツール) |
| bash_exec | Bash実行 |
| test_run | テスト実行 |
| error | エラー発生 |
| stop | Claude Code停止 |
| task_update | task-masterタスク更新 |
| other | その他 |

## インデックス

```sql
-- events テーブル
INDEX idx_events_project_id (project_id)
INDEX idx_events_occurred_at (occurred_at)
INDEX idx_events_project_type (project_id, type)
```

## リレーション

```
projects 1 --- N events
```

## マイグレーション順序

1. `create_projects_table`
2. `create_events_table`

## 初期データ (シーダー)

開発環境用に以下を投入する:

```
projects:
  - name: "claudeAgentWatch"
    root_path: "/home/takuya/work/claudeAgentWatch"
    github_repo: "mtdtky/claudeAgentWatch"
    status: "idle"
```
