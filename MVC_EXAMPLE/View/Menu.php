<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hệ thống quản lý sinh viên</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f6fa;
            text-align: center;
            margin-top: 80px;
        }
        h1 {
            color: #222;
            margin-bottom: 30px;
        }
        .menu a {
            display: block;
            width: 280px;
            margin: 10px auto;
            padding: 12px;
            text-decoration: none;
            color: ;
            font-weight: bold;
            border-radius: 10px;
            transition: 0.2s;
        }
        .menu a:hover {
            opacity: 0.85;
            transform: scale(1.02);
        }
        
    </style>
</head>
<body>
    <h1>🎓 HỆ THỐNG QUẢN LÝ SINH VIÊN</h1>
    <div class="menu">
        <a href="index.php?mode=1" class="view">Xem danh sách sinh viên</a>
        <a href="index.php?mode=3" class="add"> Thêm sinh viên mới</a>
        <a href="index.php?mode=4" class="update"> Cập nhật sinh viên</a>
        <a href="index.php?mode=5" class="delete"> Xóa sinh viên</a>
        <a href="index.php?mode=6" class="search"> Tìm kiếm sinh viên</a>
    </div>
</body>
</html>
