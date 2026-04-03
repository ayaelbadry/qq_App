<?php

class Database
{
    private static $instance = null;
    private $conn;

    private function __construct()
    {
        $config = require __DIR__ . '/../config/database.php';

        $this->conn = new mysqli(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['dbname']
        );

        if ($this->conn->connect_error) {
            die("Database connection failed");
        }
            

    }

    public static function connect()
    {
        if (self::$instance == null) {
            self::$instance = new Database();
        }

        return self::$instance->conn;
    }
}