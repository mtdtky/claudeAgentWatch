Agent Watch のMVPを開発してください。

プロジェクトの開発ルールは CLAUDE.md に従ってください。

# プロダクト概要

Agent Watch は Claude Code の作業状況をリアルタイムで可視化するダッシュボードです。

目的は以下です。

* Claude Codeが今何をしているか確認できる
* task-masterの進捗を確認できる
* GitHub Issueとの対応関係を確認できる
* スマホから進捗確認できる
* エラーや停止状態を把握できる

# MVP要件

## プロジェクト一覧

表示項目

* プロジェクト名
* 現在ブランチ
* ステータス
* 最終更新日時

## プロジェクト詳細

表示項目

* 現在タスク
* 完了タスク
* 失敗タスク
* 最新イベント

## イベントログ

記録対象

* ファイル編集
* ファイル作成
* Bash実行
* テスト実行
* エラー発生

## task-master連携

以下を表示できること

* 現在タスク
* タスク一覧
* タスク状態

## GitHub連携

以下を表示できること

* Issue番号
* タイトル
* 状態
* ラベル

## Claude Code Hooks連携

Hookイベントを受信し保存できること

# 技術要件

Backend

* Laravel 12
* PHP 8.4
* MySQL

Frontend

* Blade
* TailwindCSS

認証

* MVPでは不要

# 実装方針

まずコードを書かずに以下を作成してください。

* docs/requirements.md
* docs/architecture.md
* docs/database.md

設計レビューが完了したら実装へ進んでください。

実装中は task-master と GitHub を更新してください。

完成後は README と docs/manual-test.md を作成してください。

MVP完成を優先してください。
