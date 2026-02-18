<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Student.php';

class StudentController
{
    private $studentModel;

    public function __construct()
    {
        global $pdo;
        $this->studentModel = new Student($pdo);
    }

    // Tampilkan daftar mahasiswa
    public function index()
    {
        $students = $this->studentModel->getAll();
        require_once __DIR__ . '/../views/students/index.php';
    }

    // Tampilkan form tambah & proses simpan
    public function create()
    {
        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nim' => trim($_POST['nim'] ?? ''),
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'jurusan' => trim($_POST['jurusan'] ?? ''),
                'semester' => trim($_POST['semester'] ?? '')
            ];

            $old = $data;

            // Validasi sederhana
            if (empty($data['nim'])) {
                $errors[] = 'NIM wajib diisi';
            }
            if (empty($data['name'])) {
                $errors[] = 'Nama wajib diisi';
            }

            if (empty($errors)) {
                try {
                    $this->studentModel->create($data);
                    header('Location: index.php?action=index&success=create');
                    exit;
                } catch (PDOException $e) {
                    if ($e->getCode() == 23505) {
                        $errors[] = 'NIM sudah terdaftar';
                    } else {
                        $errors[] = 'Terjadi kesalahan: ' . $e->getMessage();
                    }
                }
            }
        }

        require_once __DIR__ . '/../views/students/create.php';
    }

    // Tampilkan form edit & proses update
    public function edit($id)
    {
        $student = $this->studentModel->getById($id);

        if (!$student) {
            header('Location: index.php?action=index&error=notfound');
            exit;
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nim' => trim($_POST['nim'] ?? ''),
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'jurusan' => trim($_POST['jurusan'] ?? ''),
                'semester' => trim($_POST['semester'] ?? '')
            ];

            // Validasi sederhana
            if (empty($data['nim'])) {
                $errors[] = 'NIM wajib diisi';
            }
            if (empty($data['name'])) {
                $errors[] = 'Nama wajib diisi';
            }

            if (empty($errors)) {
                try {
                    $this->studentModel->update($id, $data);
                    header('Location: index.php?action=index&success=update');
                    exit;
                } catch (PDOException $e) {
                    if ($e->getCode() == 23505) {
                        $errors[] = 'NIM sudah terdaftar';
                    } else {
                        $errors[] = 'Terjadi kesalahan: ' . $e->getMessage();
                    }
                }
            }

            // Update student data untuk form
            $student = array_merge($student, $data);
        }

        require_once __DIR__ . '/../views/students/edit.php';
    }

    // Proses soft delete
    public function delete($id)
    {
        $this->studentModel->delete($id);
        header('Location: index.php?action=index&success=delete');
        exit;
    }
}
