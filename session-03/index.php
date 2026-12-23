<?php
declare(strict_types=1);
session_start();

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

$topics = [
    'Hỗ trợ kỹ thuật',
    'Tư vấn học tập',
    'Góp ý môn học',
    'Khác',
];

$data = [
    'name'    => '',
    'email'   => '',
    'topic'   => $topics[0],
    'message' => '',
];
$errors = [];

$uploadDir = __DIR__ . '/uploads';
$allowedExtToMime = [
    'jpg'  => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'png'  => ['image/png'],
    'webp' => ['image/webp'],
];
$maxBytes = 2 * 1024 * 1024; // 2MB

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['name']    = trim((string)($_POST['name'] ?? ''));
    $data['email']   = strtolower(trim((string)($_POST['email'] ?? '')));
    $data['topic']   = trim((string)($_POST['topic'] ?? $topics[0]));
    $data['message'] = trim((string)($_POST['message'] ?? ''));

    if ($data['name'] === '') {
        $errors['name'] = 'Vui lòng nhập họ tên.';
    } elseif (mb_strlen($data['name']) > 100) {
        $errors['name'] = 'Họ tên tối đa 100 ký tự.';
    }

    if ($data['email'] === '') {
        $errors['email'] = 'Vui lòng nhập email.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không đúng định dạng.';
    }

    if (!in_array($data['topic'], $topics, true)) {
        $errors['topic'] = 'Chủ đề không hợp lệ.';
    }

    $msgLen = mb_strlen($data['message']);
    if ($data['message'] === '') {
        $errors['message'] = 'Vui lòng nhập nội dung liên hệ.';
    } elseif ($msgLen < 10 || $msgLen > 500) {
        $errors['message'] = 'Nội dung phải từ 10 đến 500 ký tự.';
    }

    $avatar   = $_FILES['avatar'] ?? null;
    $errCode  = (int)($avatar['error'] ?? UPLOAD_ERR_NO_FILE);
    $tmpPath  = (string)($avatar['tmp_name'] ?? '');
    $origName = (string)($avatar['name'] ?? '');
    $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

    if ($errCode === UPLOAD_ERR_NO_FILE) {
        $errors['avatar'] = 'Vui lòng chọn ảnh đại diện.';
    } elseif ($errCode !== UPLOAD_ERR_OK) {
        $errors['avatar'] = 'Lỗi tải file (mã lỗi ' . $errCode . ').';
    } else {
        $size = (int)($avatar['size'] ?? 0);
        if ($size <= 0 || $size > $maxBytes) {
            $errors['avatar'] = 'Ảnh đại diện phải lớn hơn 0 và tối đa 2MB.';
        }

        $realMime = null;
        if (is_file($tmpPath)) {
            if (class_exists('finfo')) {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $detected = $finfo->file($tmpPath);
                if (is_string($detected)) {
                    $realMime = $detected;
                }
            } elseif (function_exists('mime_content_type')) {
                $detected = mime_content_type($tmpPath);
                if (is_string($detected)) {
                    $realMime = $detected;
                }
            }
        }

        if (
            !isset($allowedExtToMime[$ext]) ||
            $realMime === null ||
            !in_array($realMime, $allowedExtToMime[$ext], true) ||
            !is_uploaded_file($tmpPath)
        ) {
            $errors['avatar'] = 'Chỉ chấp nhận ảnh JPG, JPEG, PNG hoặc WEBP hợp lệ.';
        }
    }

    if ($errors === []) {
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
            $errors['avatar'] = 'Không thể tạo thư mục lưu ảnh.';
        } else {
            $safeName = 'avatar_' . bin2hex(random_bytes(12)) . '.' . $ext;
            $destPath = $uploadDir . '/' . $safeName;

            if (!move_uploaded_file($tmpPath, $destPath)) {
                $errors['avatar'] = 'Không thể lưu ảnh đại diện lên máy chủ.';
            } else {
                $_SESSION['contact_success'] = [
                    'name'    => $data['name'],
                    'email'   => $data['email'],
                    'topic'   => $data['topic'],
                    'message' => $data['message'],
                    'avatar'  => 'uploads/' . $safeName,
                ];
                header('Location: ' . $_SERVER['PHP_SELF']);
                exit;
            }
        }
    }
}

$success = $_SESSION['contact_success'] ?? null;
unset($_SESSION['contact_success']);
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>3.8 Form liên hệ</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 28px; color: #1f2937; }
        .card { max-width: 560px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,.08); }
        h2 { margin-top: 0; text-align: center; }
        .subtitle { text-align: center; color: #64748b; margin-top: -6px; margin-bottom: 18px; font-size: 14px; }
        .field { margin-bottom: 14px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input[type="text"], input[type="email"], select, textarea {
            width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-family: inherit;
        }
        input[type="file"] { width: 100%; }
        .err { color: #dc2626; font-size: 13px; margin-top: 4px; }
        .ok { background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 14px; border-radius: 8px; margin-bottom: 16px; }
        .ok img { max-width: 120px; border-radius: 8px; margin-top: 10px; display: block; }
        button { width: 100%; padding: 12px; background: #1d6fb8; color: #fff; border: 0; border-radius: 6px; font-size: 15px; cursor: pointer; }
        button:hover { background: #155894; }
    </style>
</head>
<body>
<div class="card">
    <h2>Liên hệ</h2>
    <p class="subtitle">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

    <?php if (is_array($success)): ?>
        <div class="ok">
            <strong>Gửi liên hệ thành công!</strong><br>
            Họ tên: <?= e($success['name']) ?><br>
            Email: <?= e($success['email']) ?><br>
            Chủ đề: <?= e($success['topic']) ?><br>
            Nội dung: <?= nl2br(e($success['message'])) ?>
            <img src="<?= e($success['avatar']) ?>" alt="Ảnh đại diện">
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" novalidate>
        <div class="field">
            <label for="name">Họ tên</label>
            <input id="name" type="text" name="name" value="<?= e($data['name']) ?>">
            <?php if (isset($errors['name'])): ?><div class="err"><?= e($errors['name']) ?></div><?php endif; ?>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?= e($data['email']) ?>">
            <?php if (isset($errors['email'])): ?><div class="err"><?= e($errors['email']) ?></div><?php endif; ?>
        </div>

        <div class="field">
            <label for="topic">Chủ đề</label>
            <select id="topic" name="topic">
                <?php foreach ($topics as $t): ?>
                    <option value="<?= e($t) ?>" <?= $data['topic'] === $t ? 'selected' : '' ?>><?= e($t) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['topic'])): ?><div class="err"><?= e($errors['topic']) ?></div><?php endif; ?>
        </div>

        <div class="field">
            <label for="message">Nội dung</label>
            <textarea id="message" name="message" rows="5" placeholder="Nhập nội dung liên hệ..."><?= e($data['message']) ?></textarea>
            <?php if (isset($errors['message'])): ?><div class="err"><?= e($errors['message']) ?></div><?php endif; ?>
        </div>

        <div class="field">
            <label for="avatar">Ảnh đại diện (JPG, PNG, WEBP — tối đa 2MB)</label>
            <input id="avatar" type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            <?php if (isset($errors['avatar'])): ?><div class="err"><?= e($errors['avatar']) ?></div><?php endif; ?>
        </div>

        <button type="submit">Gửi liên hệ</button>
    </form>
</div>
</body>
</html>