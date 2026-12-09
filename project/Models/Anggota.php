<?php

class Anggota
{
    private PDO $conn;
    private string $table = 'anggota';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function getAll(): array
    {
        $query = "SELECT id, nama, email, telepon, alamat FROM {$this->table} ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $query = "SELECT id, nama, email, telepon, alamat FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): bool
    {
        $query = "INSERT INTO {$this->table} (nama, email, telepon, alamat)
                  VALUES (:nama, :email, :telepon, :alamat)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':nama' => $data['nama'],
            ':email' => $data['email'],
            ':telepon' => $data['telepon'],
            ':alamat' => $data['alamat'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $query = "UPDATE {$this->table}
                  SET nama = :nama, email = :email, telepon = :telepon, alamat = :alamat
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':nama' => $data['nama'],
            ':email' => $data['email'],
            ':telepon' => $data['telepon'],
            ':alamat' => $data['alamat'],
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
