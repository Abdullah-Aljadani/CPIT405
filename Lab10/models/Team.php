<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 10 - Team model (handles the `teams` table only)
 */

require_once __DIR__ . '/Database.php';

class Team
{
    // All teams, sorted by name
    public static function all(): array
    {
        return Database::connect()
            ->query('SELECT id, name, abbreviation FROM teams ORDER BY name')
            ->fetchAll();
    }

    // [id => "Team Name (ABC)"] for drop-downs and table labels
    public static function labelsById(): array
    {
        $labels = [];
        foreach (self::all() as $team) {
            $labels[(int) $team['id']] = $team['name'] . ' (' . $team['abbreviation'] . ')';
        }
        return $labels;
    }

    public static function exists(int $id): bool
    {
        $statement = Database::connect()->prepare('SELECT COUNT(*) FROM teams WHERE id = ?');
        $statement->execute([$id]);
        return (int) $statement->fetchColumn() > 0;
    }
}
