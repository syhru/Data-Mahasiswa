<?php

class Student
{
    private $pdo;
    private $table = 'students';

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Ambil semua data mahasiswa yang belum dihapus (is_deleted = 0)
    public function getAll()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE is_deleted = 0 ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Ambil data mahasiswa berdasarkan ID
    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id AND is_deleted = 0");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // Tambah data mahasiswa baru
    public function create($data)
    {
        $stmt = $this->pdo->prepare("INSERT INTO {$this->table} (nim, name, email, phone, jurusan, semester) VALUES (:nim, :name, :email, :phone, :jurusan, :semester)");
        return $stmt->execute([
            'nim' => $data['nim'],
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'jurusan' => $data['jurusan'],
            'semester' => $data['semester']
        ]);
    }

    // Update data mahasiswa
    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET nim = :nim, name = :name, email = :email, phone = :phone, jurusan = :jurusan, semester = :semester WHERE id = :id");
        return $stmt->execute([
            'nim' => $data['nim'],
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'jurusan' => $data['jurusan'],
            'semester' => $data['semester'],
            'id' => $id
        ]);
    }

    // Soft delete — set is_deleted = 1
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET is_deleted = 1 WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
