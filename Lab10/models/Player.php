<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 10 - Player model (handles the `players` table only)
 */

require_once __DIR__ . '/Database.php';

class Player
{
    // Players whose name contains $term, optionally only one team, best scorers first
    public static function search(string $term = '', int $teamId = 0): array
    {
        $sql = 'SELECT id, name, team_id, points, rebounds, assists
                FROM players
                WHERE name LIKE :term';
        $params = [':term' => '%' . $term . '%'];

        if ($teamId > 0) {
            $sql .= ' AND team_id = :team';
            $params[':team'] = $teamId;
        }

        $statement = Database::connect()->prepare($sql . ' ORDER BY points DESC, name');
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public static function all(): array
    {
        return self::search();
    }

    // [id => name], used to show who a comment is about
    public static function namesById(): array
    {
        $rows = Database::connect()->query('SELECT id, name FROM players ORDER BY name')->fetchAll();
        return array_column($rows, 'name', 'id');
    }

    public static function count(): int
    {
        return (int) Database::connect()->query('SELECT COUNT(*) FROM players')->fetchColumn();
    }

    public static function exists(int $id): bool
    {
        $statement = Database::connect()->prepare('SELECT COUNT(*) FROM players WHERE id = ?');
        $statement->execute([$id]);
        return (int) $statement->fetchColumn() > 0;
    }

    // Inserts a player and returns the new id
    public static function create(string $name, int $teamId, float $points, float $rebounds, float $assists): int
    {
        $connection = Database::connect();
        $statement = $connection->prepare(
            'INSERT INTO players (name, team_id, points, rebounds, assists) VALUES (?, ?, ?, ?, ?)'
        );
        $statement->execute([$name, $teamId, $points, $rebounds, $assists]);
        return (int) $connection->lastInsertId();
    }

    // Deleting a player also deletes their comments (ON DELETE CASCADE)
    public static function delete(int $id): bool
    {
        $statement = Database::connect()->prepare('DELETE FROM players WHERE id = ?');
        $statement->execute([$id]);
        return $statement->rowCount() > 0;
    }
}
