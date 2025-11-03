<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Chi tiết sinh viên</title></head>
<body>
<h2> Thông tin chi tiết sinh viên</h2>

<?php if ($student): ?>
<p><b>Mã SV:</b> <?= htmlspecialchars($student->id) ?></p>
<p><b>Tên:</b> <?= htmlspecialchars($student->name) ?></p>
<p><b>Tuổi:</b> <?= htmlspecialchars($student->age) ?></p>
<p><b>Trường:</b> <?= htmlspecialchars($student->university) ?></p>


<?php else: ?>
<p>Không tìm thấy sinh viên.</p>
<?php endif; ?>

<br><br>
<a href="index.php?mode=1"> Quay lại danh sách</a>
</body>
</html>
