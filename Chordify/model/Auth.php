<?php 

include "Connection.php";

class Auth extends Connection{
    private $conn;

    public function __construct()
    {
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function login($email, $password){
        $sql = "SELECT * FROM users WHERE email = '".$email."'";
        $query = $this->conn->query($sql);
        if($query->num_rows > 0){
            $row = $query->fetch_array();
            if(password_verify($password, $row['password'])){
                return $row['id_user'];
            }else {
                return false;
            }
        }else {
            return false;
        }
    }


}