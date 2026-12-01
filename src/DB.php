<?php

namespace App;

use PDO;
use InvalidArgumentException;

class DB
{
    private PDO $connection;

    public function __construct()
    {
        $dsn = getenv('LEARNPHP_DSN') ?: 'sqlite:' . dirname(__DIR__) . '/database/learnphp.sqlite';
        $this->connection = new PDO($dsn, getenv('LEARNPHP_DB_USER') ?: null, getenv('LEARNPHP_DB_PASSWORD') ?: null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public function connection(): PDO { return $this->connection; }

    private function identifier(string $name): string
    {
        if (!preg_match('/^[a-z_][a-z0-9_]*$/i', $name)) {
            throw new InvalidArgumentException('Invalid database identifier.');
        }
        return $name;
    }

    public function all(string $table, string $class): array
    {
        $statement = $this->connection->query('SELECT * FROM ' . $this->identifier($table) . ' ORDER BY id DESC');
        return $statement->fetchAll(PDO::FETCH_CLASS, $class);
    }

    public function find(string $table, string $class, int $id): object|false
    {
        $statement = $this->connection->prepare('SELECT * FROM ' . $this->identifier($table) . ' WHERE id = ?');
        $statement->execute([$id]);
        return $statement->fetchObject($class);
    }

    public function where(string $table, string $class, string $field, string $value): array
    {
        $statement = $this->connection->prepare('SELECT * FROM ' . $this->identifier($table) . ' WHERE ' . $this->identifier($field) . ' = ?');
        $statement->execute([$value]);
        return $statement->fetchAll(PDO::FETCH_CLASS, $class);
    }

    public function insert(string $table, array $fields): int
    {
        $columns = array_map($this->identifier(...), array_keys($fields));
        $placeholders = implode(', ', array_fill(0, count($fields), '?'));
        $statement = $this->connection->prepare('INSERT INTO ' . $this->identifier($table) . ' (' . implode(', ', $columns) . ') VALUES (' . $placeholders . ')');
        $statement->execute(array_values($fields));
        return (int) $this->connection->lastInsertId();
    }

    public function update(string $table, array $fields, int $id): void
    {
        $assignments = array_map(fn ($column) => $this->identifier($column) . ' = ?', array_keys($fields));
        $statement = $this->connection->prepare('UPDATE ' . $this->identifier($table) . ' SET ' . implode(', ', $assignments) . ', updated_at = CURRENT_TIMESTAMP WHERE id = ?');
        $statement->execute([...array_values($fields), $id]);
    }

    public function delete(string $table, int $id): void
    {
        $statement = $this->connection->prepare('DELETE FROM ' . $this->identifier($table) . ' WHERE id = ?');
        $statement->execute([$id]);
    }
}
