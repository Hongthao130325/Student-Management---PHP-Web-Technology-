<?php
require_once "./Model/M_Student.php";

class C_Student {
    private $model;

    public function __construct() {
        $this->model = new M_Student();
    }

    public function invoke() {
        $mode = $_GET['mode'] ?? 1;

        switch ($mode) {
            // 1️⃣ Xem danh sách
            case 1:
                $students = $this->model->getAll();
                include "./View/StudentList.php";
                break;

            // 2️⃣ Xem chi tiết
            case 2:
                $id = $_GET['id'] ?? null;
                $student = $this->model->getById($id);
                include "./View/StudentDetail.php";
                break;

            // 3️⃣ Thêm mới
            case 3:
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $this->model->insert($_POST['id'], $_POST['name'], $_POST['age'], $_POST['university']);
                    header("Location: index.php?mode=1");
                } else {
                    include "./View/StudentForm.php";
                }
                break;

            // 4️⃣ Cập nhật
            case 4:
                if (!isset($_GET['id'])) {
                    $students = $this->model->getAll();
                    include "./View/StudentList.php";
                } else {
                    $id = $_GET['id'];
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        $this->model->update($id, $_POST['name'], $_POST['age'], $_POST['university']);
                        header("Location: index.php?mode=1");
                    } else {
                        $student = $this->model->getById($id);
                        include "./View/StudentForm.php";
                    }
                }
                break;

            // 5️⃣ Xóa
            case 5:
                if (!isset($_GET['id'])) {
                    $students = $this->model->getAll();
                    include "./View/StudentList.php";
                } else {
                    $this->model->delete($_GET['id']);
                    header("Location: index.php?mode=1");
                }
                break;

            // 6️⃣ Tìm kiếm
            case 6:
                $keyword = $_GET['keyword'] ?? "";
                if ($keyword == "") {
                    include "./View/SearchForm.php";
                } else {
                    $students = $this->model->search($keyword);
                    include "./View/StudentList.php";
                }
                break;

            default:
                include "./View/Menu.php";
        }
    }
}
?>
