<?php
require_once "E_Student.php";

class M_Student {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "dulieusv");
        if ($this->conn->connect_error) {
            die("Kết nối thất bại: " . $this->conn->connect_error);
        }
    }

    public function getAll() {
        $result = $this->conn->query("SELECT * FROM sinhvien");
        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = new E_Student($row['id'], $row['name'], $row['age'], $row['university']);
        }
        return $students;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM sinhvien WHERE id=?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return new E_Student($row['id'], $row['name'], $row['age'], $row['university']);
        }
        return null;
    }

    public function insert($id, $name, $age, $university) {
        $stmt = $this->conn->prepare("INSERT INTO sinhvien VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $id, $name, $age, $university);
        $stmt->execute();
    }

    public function update($id, $name, $age, $university) {
        $stmt = $this->conn->prepare("UPDATE sinhvien SET name=?, age=?, university=? WHERE id=?");
        $stmt->bind_param("ssss", $name, $age, $university, $id);
        $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM sinhvien WHERE id=?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
    }

    public function search($keyword) {
        $stmt = $this->conn->prepare("
            SELECT * FROM sinhvien 
            WHERE id LIKE ? OR name LIKE ? OR age LIKE ? OR university LIKE ?
        ");
        $kw = "%$keyword%";
        $stmt->bind_param("ssss", $kw, $kw, $kw, $kw);
        $stmt->execute();
        $result = $stmt->get_result();
        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = new E_Student($row['id'], $row['name'], $row['age'], $row['university']);
        }
        return $students;
    }
}
?>
