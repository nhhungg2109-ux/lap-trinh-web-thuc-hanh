<?php
$studentName = "Nguyễn Thị Nhung";
$studentId = "225002022";
$className = "CNTT D2025A - Đại học Thủ đô Hà Nội";
$email = "nhhungg2109@gmail.com";

$projects = [
    [
        "title" => "Thực hành Lập trình Web (9 buổi)",
        "role" => "Sinh viên thực hiện",
        "tech" => "PHP 8.3, MySQL 8.4, HTML, CSS, JavaScript",
        "description" => "Thực hành lập trình PHP cơ bản, xử lý form, kết nối cơ sở dữ liệu MySQL và xây dựng trang web động."
    ],
    [
        "title" => "Website Quản lý thông tin / Bán hàng (Đồ án môn học)",
        "role" => "Sinh viên thực hiện",
        "tech" => "PHP, MySQL, Bootstrap",
        "description" => "Xây dựng các chức năng thêm, sửa, xóa, tìm kiếm dữ liệu và quản lý phiên đăng nhập."
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu bản thân - <?= htmlspecialchars($studentName) ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; color: #1f2937; max-width: 800px; margin: 40px auto; padding: 0 16px; line-height: 1.6; }
        .box { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 18px 20px; margin-bottom: 16px; }
        h1 { margin-top: 0; color: #111827; }
        h2 { color: #2563eb; margin-bottom: 12px; }
        .tech { display: inline-block; background: #dbeafe; color: #1e40af; padding: 2px 10px; border-radius: 999px; font-size: 13px; margin-bottom: 8px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Giới thiệu bản thân</h1>
        <p><strong>Họ và tên:</strong> <?= htmlspecialchars($studentName) ?></p>
        <p><strong>Mã sinh viên:</strong> <?= htmlspecialchars($studentId) ?></p>
        <p><strong>Lớp:</strong> <?= htmlspecialchars($className) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
    </div>

    <h2>Các dự án Lập trình Web</h2>
    <?php foreach ($projects as $project): ?>
        <div class="box">
            <h3><?= htmlspecialchars($project["title"]) ?></h3>
            <div class="tech"><?= htmlspecialchars($project["tech"]) ?></div>
            <p><strong>Vai trò:</strong> <?= htmlspecialchars($project["role"]) ?></p>
            <p><?= htmlspecialchars($project["description"]) ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>
