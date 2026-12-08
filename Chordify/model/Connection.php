<?php 

class Connection{
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $dbName = "chordify";
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->dbName);
    }

    public function getConnection(){
        return $this->conn;
    }
}