<?php

class Buku
{
    private PDO $conn;
    private string $table = 'buku';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function getAll(): array
    {
        $query = "SELECT b.id, b.judul, b.penulis, b.tahun_terbit, b.stok, b.kategori_id,
                         k.nama_kategori, k.rak
                  FROM {$this->table} b
                  INNER JOIN kategori k ON b.kategori_id = k.id
                  ORDER BY b.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $query = "SELECT id, judul, penulis, tahun_terbit, stok, kategori_id
                  FROM {$this->table}
                  WHERE id = :id
                  LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): bool
    {
        $query = "INSERT INTO {$this->table} (judul, penulis, tahun_terbit, stok, kategori_id)
                  VALUES (:judul, :penulis, :tahun_terbit, :stok, :kategori_id)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':judul' => $data['judul'],
            ':penulis' => $data['penulis'],
            ':tahun_terbit' => (int) $data['tahun_terbit'],
            ':stok' => (int) $data['stok'],
            ':kategori_id' => (int) $data['kategori_id'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $query = "UPDATE {$this->table}
                  SET judul = :judul,
                      penulis = :penulis,
                      tahun_terbit = :tahun_terbit,
                      stok = :stok,
                      kategori_id = :kategori_id
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':judul' => $data['judul'],
            ':penulis' => $data['penulis'],
            ':tahun_terbit' => (int) $data['tahun_terbit'],
            ':stok' => (int) $data['stok'],
            ':kategori_id' => (int) $data['kategori_id'],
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
