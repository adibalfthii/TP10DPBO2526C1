<?php

class Peminjaman
{
    private PDO $conn;
    private string $table = 'peminjaman';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function getAll(): array
    {
        $query = "SELECT p.id, p.anggota_id, p.buku_id, p.tanggal_pinjam, p.tanggal_kembali, p.status,
                         a.nama AS nama_anggota, b.judul AS judul_buku
                  FROM {$this->table} p
                  INNER JOIN anggota a ON p.anggota_id = a.id
                  INNER JOIN buku b ON p.buku_id = b.id
                  ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $query = "SELECT id, anggota_id, buku_id, tanggal_pinjam, tanggal_kembali, status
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
        $query = "INSERT INTO {$this->table} (anggota_id, buku_id, tanggal_pinjam, tanggal_kembali, status)
                  VALUES (:anggota_id, :buku_id, :tanggal_pinjam, :tanggal_kembali, :status)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':anggota_id' => (int) $data['anggota_id'],
            ':buku_id' => (int) $data['buku_id'],
            ':tanggal_pinjam' => $data['tanggal_pinjam'],
            ':tanggal_kembali' => !empty($data['tanggal_kembali']) ? $data['tanggal_kembali'] : null,
            ':status' => $data['status'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $query = "UPDATE {$this->table}
                  SET anggota_id = :anggota_id,
                      buku_id = :buku_id,
                      tanggal_pinjam = :tanggal_pinjam,
                      tanggal_kembali = :tanggal_kembali,
                      status = :status
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':anggota_id' => (int) $data['anggota_id'],
            ':buku_id' => (int) $data['buku_id'],
            ':tanggal_pinjam' => $data['tanggal_pinjam'],
            ':tanggal_kembali' => !empty($data['tanggal_kembali']) ? $data['tanggal_kembali'] : null,
            ':status' => $data['status'],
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
