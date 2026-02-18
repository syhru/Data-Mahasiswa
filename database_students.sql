-- ================================================
-- Database: tugas_php_session_3
-- Export Data Mahasiswa
-- ================================================

-- Buat tabel students
CREATE TABLE IF NOT EXISTS students (
    id SERIAL PRIMARY KEY,
    nim VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    jurusan VARCHAR(100),
    semester INTEGER,
    is_deleted INTEGER DEFAULT 0
);

-- Insert data dummy
INSERT INTO students (nim, name, email, phone, jurusan, semester) VALUES
('2024001', 'Ahmad Fauzi', 'ahmad.fauzi@email.com', '081234567890', 'Teknik Informatika', 3),
('2024002', 'Siti Nurhaliza', 'siti.nurhaliza@email.com', '082345678901', 'Sistem Informasi', 5),
('2024003', 'Budi Santoso', 'budi.santoso@email.com', '083456789012', 'Teknik Informatika', 1),
('2024004', 'Dewi Lestari', 'dewi.lestari@email.com', '084567890123', 'Manajemen', 7),
('2024005', 'Rizky Pratama', 'rizky.pratama@email.com', '085678901234', 'Akuntansi', 3),
('2024006', 'Nur Aisyah', 'nur.aisyah@email.com', '086789012345', 'Teknik Informatika', 5),
('2024007', 'Dimas Ardianto', 'dimas.ardianto@email.com', '087890123456', 'Sistem Informasi', 1),
('2024008', 'Putri Rahayu', 'putri.rahayu@email.com', '088901234567', 'Manajemen', 3),
('2024009', 'Fajar Hidayat', 'fajar.hidayat@email.com', '089012345678', 'Akuntansi', 5),
('2024010', 'Anisa Rahma', 'anisa.rahma@email.com', '081122334455', 'Teknik Informatika', 7);
