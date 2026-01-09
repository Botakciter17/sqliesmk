<?php
/**
 * Database Configuration
 * SMK Tunas Harapan Pati - CTF Challenge
 */

// Support Docker environment variables with fallback for local development
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';
$db_name = getenv('DB_NAME') ?: 'smkth_ctf';

// Koneksi ke MySQL
$conn = mysqli_connect($db_host, $db_user, $db_pass);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Buat database jika belum ada
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $db_name";
mysqli_query($conn, $sql_create_db);

// Pilih database
mysqli_select_db($conn, $db_name);

// Buat tabel users jika belum ada
$sql_create_table = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql_create_table);

// Cek apakah admin sudah ada
$check_admin = mysqli_query($conn, "SELECT * FROM users WHERE username = 'admin'");
if (mysqli_num_rows($check_admin) == 0) {
    // Insert admin user dengan password yang susah ditebak
    $admin_password = 'X9#kL2$mN7@pQ4&vR1'; // Password yang tidak bisa ditebak
    $sql_insert = "INSERT INTO users (username, password, role) VALUES ('admin', '$admin_password', 'admin')";
    mysqli_query($conn, $sql_insert);
    
    // Insert beberapa user lain
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('guru1', 'password123', 'guru')");
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('siswa1', 'siswa123', 'siswa')");
}
?>
