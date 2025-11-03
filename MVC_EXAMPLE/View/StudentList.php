<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Danh sách sinh viên</title>
</head>
<body>
<h2> Danh sách sinh viên</h2>
<table border="1" cellpadding="6" cellspacing="0">
<tr><th>ID</th><th>Tên sinh viên</th></tr>

<?php
$currentMode = $_GET['mode'] ?? 1;
foreach ($students as $s):
    $link = "index.php?mode=2&id={$s->id}";
    if ($currentMode == 4) $link = "index.php?mode=4&id={$s->id}";
    if ($currentMode == 5) $link = "index.php?mode=5&id={$s->id}";
?>
<tr>
    <td><?= htmlspecialchars($s->id) ?></td>
    <td><a href="<?= $link ?>"><?= htmlspecialchars($s->name) ?></a></td>
</tr>
<?php endforeach; ?>

</table>
<br>
<a href="index.php"> Về menu chính</a>
</body>
</html>
