<?php
// services/DBService.php

class DBService {
    private static $instance = null;
    private $conn;

    // Define secure connection parameters (use environment variables in production!)
    private $host = 'localhost';
    private $db   = 'sigep';
    private $user = 'root'; // CHANGE THIS
    private $pass = '2003'; // CHANGE THIS+-
    private $charset = 'utf8mb4';

    private function __construct() {
        $dsn = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
        $options = [
            // Throw exceptions on errors, which simplifies error handling
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Fetch results as objects by default, improving OOP structure
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,

            //AL AGREGAR ESTO FUNCIONÓ EL LOGIN PERO SE DESCOMPUSO TODO LO DEMÁS
            //PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // ESTO ES LO CLAVE

            // Disable emulated prepared statements for security (mandatory with PDO)
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        try {
            $this->conn = new PDO($dsn, $this->user, $this->pass, $options);
        } catch (\PDOException $e) {
            // Log the error details instead of displaying them publicly for security
            error_log("DB Connection Error: " . $e->getMessage());
            die("Database connection failed. Please check the system logs.");
        }
    }

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new DBService();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }
}