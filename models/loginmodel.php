<?php

class LoginModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Check staff login credentials
    public function login($username, $password) {

        $sql = "SELECT * FROM tbl_staffs_a218194
                WHERE fld_staff_username = :username
                AND fld_staff_password = :password";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':username', $username);
        $stmt->bindValue(':password', md5($password));

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

?>