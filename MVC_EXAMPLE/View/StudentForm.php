<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title><?= isset($student) ? "Cập nhật" : "Thêm" ?> sinh viên</title></head>
<body>


<form method="post">
    <?php if (!isset($student)): ?>
        <label>Mã sinh viên:</label><input type="text" name="id" required><br>
    <?php endif; ?>
    <label>Tên:</label><input type="text" name="name" value="<?= $student->name ?? '' ?>" required><br>
    <label>Tuổi:</label><input type="text" name="age" value="<?= $student->age ?? '' ?>" required><br>
    <label>Trường:</label><input type="text" name="university" value="<?= $student->university ?? '' ?>" required><br>
    <button type="submit"> Lưu</button>
</form>

<a href="index.php"> Về menu chính</a>
</body>
</html>
