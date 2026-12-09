<?php

class Kategori
{
    private PDO $conn;
    private string $table = 'kategori';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function getAll(): array
    {
        $query = "SELECT id, nama_kategori, rak FROM {$this->table} ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $query = "SELECT id, nama_kategori, rak FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): bool
    {
        $query = "INSERT INTO {$this->table} (nama_kategori, rak) VALUES (:nama_kategori, :rak)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':nama_kategori' => $data['nama_kategori'],
            ':rak' => $data['rak'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $query = "UPDATE {$this->table} SET nama_kategori = :nama_kategori, rak = :rak WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':nama_kategori' => $data['nama_kategori'],
            ':rak' => $data['rak'],
            ':id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([':id' => $id]);
    }
}
