<?php
// config.php - Koneksi database
$host = 'localhost';
$dbname = 'omadata_air';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Jika database tidak ada, buat otomatis
    try {
        $conn_temp = new PDO("mysql:host=$host", $username, $password);
        $conn_temp->exec("CREATE DATABASE IF NOT EXISTS $dbname");
        $conn_temp = null;
        
        // Sekarang connect ke database yang baru dibuat
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Buat tabel-tabel yang diperlukan
        include 'create_tables.php';
        
    } catch(PDOException $e) {
        die("Koneksi database gagal: " . $e->getMessage());
    }
}
?>