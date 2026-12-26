
<?php

class StaffModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // READ all records
    public function readAll() {
        $sql = "SELECT * FROM tbl_staffs_a218194
                ORDER BY fld_staff_num ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // CREATE a new staff
    public function create($data) {
        $sql = "INSERT INTO tbl_staffs_a218194
                (
                    fld_staff_num,
                    fld_staff_name,
                    fld_staff_phone,
                    fld_staff_email,
                    fld_staff_username,
                    fld_staff_password,
                    fld_staff_role
                )
                VALUES
                (
                    :staff_num,
                    :staff_name,
                    :staff_phone,
                    :staff_email,
                    :staff_username,
                    :staff_password,
                    :staff_role
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':staff_num', $data['staff_num']);
        $stmt->bindValue(':staff_name', $data['staff_name']);
        $stmt->bindValue(':staff_phone', $data['staff_phone']);
        $stmt->bindValue(':staff_email', $data['staff_email']);
        $stmt->bindValue(':staff_username', $data['staff_username']);
        $stmt->bindValue(':staff_password', md5($data['staff_password']));
        $stmt->bindValue(':staff_role', $data['staff_role']);

        return $stmt->execute();
    }

    // READ a single record by ID
    public function readById($id) {
        $sql = "SELECT * FROM tbl_staffs_a218194
                WHERE fld_staff_num = :staff_num";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE a staff
    public function update($data) {

        if (!empty($data['staff_password'])) {

            $sql = "UPDATE tbl_staffs_a218194
                    SET fld_staff_num = :new_staff_num,
                        fld_staff_name = :staff_name,
                        fld_staff_phone = :staff_phone,
                        fld_staff_email = :staff_email,
                        fld_staff_username = :staff_username,
                        fld_staff_password = :staff_password,
                        fld_staff_role = :staff_role
                    WHERE fld_staff_num = :original_staff_num";

        } else {

            $sql = "UPDATE tbl_staffs_a218194
                    SET fld_staff_num = :new_staff_num,
                        fld_staff_name = :staff_name,
                        fld_staff_phone = :staff_phone,
                        fld_staff_email = :staff_email,
                        fld_staff_username = :staff_username,
                        fld_staff_role = :staff_role
                    WHERE fld_staff_num = :original_staff_num";
        }

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':original_staff_num', $data['original_staff_num']);
        $stmt->bindValue(':new_staff_num', $data['staff_num']);
        $stmt->bindValue(':staff_name', $data['staff_name']);
        $stmt->bindValue(':staff_phone', $data['staff_phone']);
        $stmt->bindValue(':staff_email', $data['staff_email']);
        $stmt->bindValue(':staff_username', $data['staff_username']);
        $stmt->bindValue(':staff_role', $data['staff_role']);

        if (!empty($data['staff_password'])) {
            $stmt->bindValue(
                ':staff_password',
                md5($data['staff_password'])
            );
        }

        return $stmt->execute();
    }

    // DELETE a staff
    public function delete($id) {
        $sql = "DELETE FROM tbl_staffs_a218194
                WHERE fld_staff_num = :staff_num";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $id);

        return $stmt->execute();
    }
}

?>
