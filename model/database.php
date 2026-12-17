<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "db_perpustakaan";
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass);
        if ($this->conn->connect_error) {
            die("Koneksi ke MySQL gagal: " . $this->conn->connect_error);
        }

        $this->conn->query("CREATE DATABASE IF NOT EXISTS `{$this->dbname}`");
        $this->conn->select_db($this->dbname);

        $sqlBooks = "CREATE TABLE IF NOT EXISTS books (
            id INT AUTO_INCREMENT PRIMARY KEY,
            cover VARCHAR(150) NOT NULL,
            title VARCHAR(150) NOT NULL,
            author VARCHAR(100) NOT NULL,
            edition VARCHAR(50) NOT NULL,
            stock INT NOT NULL DEFAULT 0
        )";
        if (!$this->conn->query($sqlBooks)) {
            die("Gagal membuat tabel books: " . $this->conn->error);
        }

        $sqlUsers = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        if (!$this->conn->query($sqlUsers)) {
            die("Gagal membuat tabel users: " . $this->conn->error);
        }
    }
}