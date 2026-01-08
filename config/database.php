<?php
// Jangan mulai session di sini
// Hanya buat class Database saja

class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "skincare";
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);
        
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    public function checkLogin() {
        // Pastikan session sudah dimulai
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            header("Location: ../modules/auth/login.php");
            exit();
        }
    }

    public function isAdmin() {
        // Pastikan session sudah dimulai
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }
    
    // Helper function untuk escape string
    public function escape($string) {
        return $this->conn->real_escape_string($string);
    }
    
    // Helper function untuk query
    public function query($sql) {
        return $this->conn->query($sql);
    }
}
?>