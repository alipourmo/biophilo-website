<?php

declare(strict_types=1);

final class Database
{
    private PDO $pdo;
    private string $driver;

    public function __construct(array $config)
    {
        $this->driver = $config['driver'] ?? 'mysql';

        if ($this->driver === 'sqlite') {
            $path = $config['sqlite_path'] ?? $config['database'];
            $this->pdo = new PDO('sqlite:' . $path, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $this->pdo->exec('PRAGMA foreign_keys = ON');
            return;
        }

        if ($this->driver !== 'mysql') {
            throw new RuntimeException('Unsupported database driver.');
        }

        $host = $config['host'] ?? '127.0.0.1';
        $port = (int) ($config['port'] ?? 3306);
        $name = $config['database'] ?? '';
        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
        $this->pdo = new PDO($dsn, $config['username'] ?? '', $config['password'] ?? '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ]);
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }

    public function driver(): string
    {
        return $this->driver;
    }

    public function query(string $sql, array $params = []): PDOStatement
    {
        $statement = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $parameter = is_int($key) ? $key + 1 : $key;
            $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            if ($value === null) {
                $type = PDO::PARAM_NULL;
            } elseif (is_bool($value)) {
                $type = PDO::PARAM_BOOL;
            }
            $statement->bindValue($parameter, $value, $type);
        }
        $statement->execute();
        return $statement;
    }

    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    public function fetch(string $sql, array $params = []): ?array
    {
        $row = $this->query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public function value(string $sql, array $params = [])
    {
        $value = $this->query($sql, $params)->fetchColumn();
        return $value === false ? null : $value;
    }

    public function insert(string $table, array $data): string
    {
        $this->assertIdentifier($table);
        $columns = array_keys($data);
        foreach ($columns as $column) {
            $this->assertIdentifier($column);
        }
        $quoted = array_map(static fn (string $column): string => '`' . $column . '`', $columns);
        $placeholders = array_fill(0, count($columns), '?');
        $sql = 'INSERT INTO `' . $table . '` (' . implode(', ', $quoted) . ') VALUES (' . implode(', ', $placeholders) . ')';
        $this->query($sql, array_values($data));
        return $this->pdo->lastInsertId();
    }

    public function update(string $table, array $data, array $where): int
    {
        $this->assertIdentifier($table);
        $sets = [];
        foreach (array_keys($data) as $column) {
            $this->assertIdentifier($column);
            $sets[] = '`' . $column . '` = ?';
        }
        $conditions = [];
        foreach (array_keys($where) as $column) {
            $this->assertIdentifier($column);
            $conditions[] = '`' . $column . '` = ?';
        }
        $sql = 'UPDATE `' . $table . '` SET ' . implode(', ', $sets) . ' WHERE ' . implode(' AND ', $conditions);
        $statement = $this->query($sql, array_merge(array_values($data), array_values($where)));
        return $statement->rowCount();
    }

    public function delete(string $table, array $where): int
    {
        $this->assertIdentifier($table);
        $conditions = [];
        foreach (array_keys($where) as $column) {
            $this->assertIdentifier($column);
            $conditions[] = '`' . $column . '` = ?';
        }
        $sql = 'DELETE FROM `' . $table . '` WHERE ' . implode(' AND ', $conditions);
        return $this->query($sql, array_values($where))->rowCount();
    }

    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }

    public function beginTransaction(): void
    {
        $this->pdo->beginTransaction();
    }

    public function commit(): void
    {
        $this->pdo->commit();
    }

    public function rollBack(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    public function tableExists(string $table): bool
    {
        $this->assertIdentifier($table);
        if ($this->driver === 'sqlite') {
            $row = $this->fetch("SELECT name FROM sqlite_master WHERE type = 'table' AND name = ?", [$table]);
            return $row !== null;
        }
        $row = $this->fetch('SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?', [$table]);
        return $row !== null;
    }

    private function assertIdentifier(string $identifier): void
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $identifier)) {
            throw new InvalidArgumentException('Invalid database identifier.');
        }
    }
}
