<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 10 - Comment model (handles the `comments` table only)
 */

require_once __DIR__ . '/Database.php';

class Comment
{
    // Newest comments first
    public static function all(): array
    {
        return Database::connect()
            ->query('SELECT id, player_id, author, body, created_at FROM comments ORDER BY created_at DESC, id DESC')
            ->fetchAll();
    }

    public static function create(int $playerId, string $author, string $body): int
    {
        $connection = Database::connect();
        $statement = $connection->prepare('INSERT INTO comments (player_id, author, body) VALUES (?, ?, ?)');
        $statement->execute([$playerId, $author, $body]);
        return (int) $connection->lastInsertId();
    }

    public static function delete(int $id): bool
    {
        $statement = Database::connect()->prepare('DELETE FROM comments WHERE id = ?');
        $statement->execute([$id]);
        return $statement->rowCount() > 0;
    }
}
