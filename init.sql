-- Inisialisasi Database untuk CTF Challenge
-- SMK Tunas Harapan Pati

USE smkth_ctf;

-- Buat tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert admin user dengan password yang susah ditebak
INSERT INTO users (username, password, role) VALUES 
    ('admin', 'X9#kL2$mN7@pQ4&vR1!zT8', 'admin'),
    ('guru1', 'gurupassword123', 'guru'),
    ('siswa1', 'siswapassword456', 'siswa'),
    ('operator', 'op3r4t0rS3cur3!', 'operator');
