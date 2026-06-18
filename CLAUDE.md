# Development Rules

このプロジェクトでは、必ず task-master と GitHub Issues を併用する。

## Task Management

- 作業開始前に task-master の next task を確認する
- 新しい作業は task-master に登録する
- 作業開始時にステータスを in-progress にする
- 作業完了時に done にする

## GitHub Issues

- task-master の各タスクに対応する GitHub Issue を作成する
- task-master ID と GitHub Issue番号を対応付ける
- 対応表は docs/task-github-map.md に保存する
- 作業開始・完了・ブロック時は GitHub Issue にコメントする

## Implementation Flow

1. task-master next を確認
2. 対応する GitHub Issue を確認
3. 実装する
4. テストする
5. 結果を docs/manual-test.md に記録する
6. task-master と GitHub Issue を更新する

## Restrictions

- 本番デプロイは禁止
- 外部APIトークンをコードに直書きしない
- 破壊的操作は禁止
- 不明点は合理的に判断し、docs/notes.md に記録する