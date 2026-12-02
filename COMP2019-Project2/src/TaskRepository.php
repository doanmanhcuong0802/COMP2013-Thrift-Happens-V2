<?php
declare(strict_types=1);

class TaskRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function add(int $accountId, string $title, int $priority): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO task (account_id, title, priority, done)
             VALUES (:account_id, :title, :priority, 0)'
        );

        $statement->execute([
            'account_id' => $accountId,
            'title' => $title,
            'priority' => $priority
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findByAccount(int $accountId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, title, priority, done
             FROM task
             WHERE account_id = :account_id
             ORDER BY id'
        );

        $statement->execute([
            'account_id' => $accountId
        ]);

        $tasks = $statement->fetchAll();

        foreach ($tasks as &$task) {
            $task['id'] = (int) $task['id'];
            $task['priority'] = (int) $task['priority'];
            $task['done'] = (int) $task['done'];
        }

        unset($task);

        return $tasks;
    }

    public function markDone(int $accountId, int $taskId): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT id FROM task
             WHERE id = :id AND account_id = :account_id'
        );

        $statement->execute([
            'id' => $taskId,
            'account_id' => $accountId
        ]);

        if ($statement->fetch() === false) {
            return false;
        }

        $statement = $this->pdo->prepare(
            'UPDATE task
             SET done = 1
             WHERE id = :id AND account_id = :account_id'
        );

        $statement->execute([
            'id' => $taskId,
            'account_id' => $accountId
        ]);

        return true;
    }

    public function remove(int $accountId, int $taskId): bool
    {
        $statement = $this->pdo->prepare(
            'DELETE FROM task
             WHERE id = :id AND account_id = :account_id'
        );

        $statement->execute([
            'id' => $taskId,
            'account_id' => $accountId
        ]);

        return $statement->rowCount() > 0;
    }

    public function getSummary(int $accountId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN done = 1 THEN 1 ELSE 0 END) AS done,
                SUM(CASE WHEN done = 0 THEN 1 ELSE 0 END) AS open,
                SUM(CASE WHEN done = 0 AND priority = 1 THEN 1 ELSE 0 END) AS high,
                SUM(CASE WHEN done = 0 AND priority = 2 THEN 1 ELSE 0 END) AS medium,
                SUM(CASE WHEN done = 0 AND priority = 3 THEN 1 ELSE 0 END) AS low
             FROM task
             WHERE account_id = :account_id'
        );

        $statement->execute([
            'account_id' => $accountId
        ]);

        $summary = $statement->fetch();

        return [
            'total' => (int) $summary['total'],
            'done' => (int) $summary['done'],
            'open' => (int) $summary['open'],
            'high' => (int) $summary['high'],
            'medium' => (int) $summary['medium'],
            'low' => (int) $summary['low']
        ];
    }
}
