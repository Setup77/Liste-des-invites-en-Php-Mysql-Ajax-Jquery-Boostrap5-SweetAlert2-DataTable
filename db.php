<?php

class Database {

    private $dsn = "mysql:host=localhost;dbname=php_oops_crud";
    private $user = "root";
    private $pass = "";
    private $conn;

    public function __construct() {
        try {
            $this->conn = new PDO($this->dsn, $this->user, $this->pass);
            //   echo 'Succefully Connected!';
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    public function insert($fname, $lname, $email, $phone, $image) {

        $sql = "INSERT INTO users (first_name, last_name, email, phone, image, dateAjout, dateModify) VALUES (:fname, :lname, :email, :phone, :image, :dateAjout, :dateModify)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['fname' => $fname, 'lname' => $lname, 'email' => $email, 'phone' => $phone, 'image' => $image, 'dateAjout' => time(),  'dateModify' => time()]);

        return true;
    }

    public function read() {
        $data = array();

        $sql = "SELECT * FROM users ORDER BY dateModify  desc  ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($result as $row) {
            $data[] = $row;
        }
        return $data;
    }

    public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result;
    }

    public function update($id, $fname, $lname, $email, $phone, $image) {
        $sql = "UPDATE users SET first_name = :fname, last_name= :lname, email = :email, phone = :phone, image = :image, dateModify =:dateModify  WHERE id = :id ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['fname' => $fname, 'lname' => $lname, 'email' => $email, 'phone' => $phone, 'image' => $image, 'id' => $id, 'dateModify' => time()]);

        return true;
    }

    public function delete($id) {
        $sql = "DELETE FROM users WHERE id = :id ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return true;
    }

    public function totalRowCount() {
        $sql = "SELECT * FROM users";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $t_rows = $stmt->rowCount();
        return $t_rows;
    }

}

//$ob = new Database();
//print_r($ob->read()) ;
//echo $ob->totalRowCount();
?>
