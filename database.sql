CREATE DATABASE IF NOT EXISTS db_akademik
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_akademik;

CREATE TABLE IF NOT EXISTS mata_kuliah (
    IdMataKuliah INT AUTO_INCREMENT PRIMARY KEY,
    KodeMataKuliah VARCHAR(20) NOT NULL UNIQUE,
    NamaMataKuliah VARCHAR(100) NOT NULL UNIQUE,
    ProgramStudi VARCHAR(50) NOT NULL,
    Semester INT NOT NULL,
    SKS INT NOT NULL,
    Status ENUM('Aktif', 'Tidak Aktif') NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
