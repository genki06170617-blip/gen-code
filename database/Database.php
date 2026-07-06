<?php

class Database
{
    // Database credentials
    private $server_name = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "sales_oop";

    // Connection
    protected $conn;

    // Constructor
    public function __construct()
    {
        $this->conn = new mysqli(
            $this->server_name,
            $this->username,
            $this->password,
            $this->database
        );

        if ($this->conn->connect_error) {
            die("Connection Failed: " . $this->conn->connect_error);
        }
    }

    // Destructor
    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>