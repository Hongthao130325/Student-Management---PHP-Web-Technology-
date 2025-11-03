<?php
require_once "./Controller/C_Student.php";

$mode = $_GET['mode'] ?? 0;

if ($mode == 0) {
    include "./View/Menu.php"; // Menu chính
} else {
    $controller = new C_Student();
    $controller->invoke();
}
?>
