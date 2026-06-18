# Agent Watch - 要件定義

## プロダクト概要

Agent Watch は Claude Code の作業状況をリアルタイムで可視化するダッシュボードです。

## ユーザーストーリー

- 開発者として、Claude Codeが今何をしているかをブラウザから確認したい
- 開発者として、task-masterのタスク進捗をリアルタイムで把握したい
- 開発者として、GitHub Issueとタスクの対応関係を確認したい
- 開発者として、スマホからも進捗を確認したい
- 開発者として、エラーや停止状態を素早く把握したい

## 機能要件

### プロジェクト一覧画面

| 項目 | 内容 |
|------|------|
| プロジェクト名 | 監視対象ディレクトリ名 |
| 現在ブランチ | gitのブランチ名 |
| ステータス | active / idle / error |
| 最終更新日時 | 最後にイベントを受信した日時 |

### プロジェクト詳細画面

| 項目 | 内容 |
|------|------|
| 現在タスク | task-masterで in-progress のタスク |
| 完了タスク | task-masterで done のタスク数 |
| 失敗タスク | task-masterで failed のタスク数 |
| 最新イベント | 直近のイベントログ (最大20件) |

### イベントログ

記録対象のイベント:

| イベント種別 | トリガー |
|-------------|---------|
| file_edit | ファイル編集 (EditツールまたはWriteツール) |
| file_create | ファイル作成 |
| bash_exec | Bashコマンド実行 |
| test_run | テスト実行 (npm test, php artisan test 等) |
| error | エラー発生 |
| task_update | task-masterのタスク状態変化 |

### task-master連携

- 現在タスク (in-progress) の表示
- タスク一覧 (全タスクのID・タイトル・状態)
- タスク状態の色分け表示 (pending/in-progress/done/failed)

### GitHub連携

- Issue番号・タイトル・状態 (open/closed) の表示
- Issueのラベル表示
- task-masterタスクとの対応関係表示 (docs/task-github-map.md 参照)

### Claude Code Hooks連携

Claude Codeのhookイベントを受信してイベントログに保存する。

受信するhookイベント:
- `PreToolUse` - ツール実行前
- `PostToolUse` - ツール実行後
- `Stop` - Claude Code停止時

## 非機能要件

| 項目 | 要件 |
|------|------|
| レスポンス | ページ表示 2秒以内 |
| モバイル対応 | スマホブラウザで操作可能 |
| リアルタイム | イベント受信から表示まで5秒以内 |
| 認証 | MVP段階では不要 |

## 画面一覧

1. `/` - プロジェクト一覧
2. `/projects/{id}` - プロジェクト詳細
3. `/projects/{id}/events` - イベントログ
4. `/api/hooks` - Claude Code Hooks受信エンドポイント (POST)
5. `/api/projects/{id}/tasks` - task-master情報 (JSON)
6. `/api/projects/{id}/issues` - GitHub Issue情報 (JSON)
