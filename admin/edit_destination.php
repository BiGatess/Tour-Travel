<?php
session_start();
if (!isset($_SESSION['is_admin_logged_in']) || $_SESSION['is_admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$dest_id = $_GET['id'] ?? null;
if (!$dest_id) { die('ID destination không hợp lệ.'); }

$destinations = json_decode(file_get_contents('../data/destinations.json'), true);
$destination_to_edit = null;
foreach ($destinations as $dest) {
    if ($dest['id'] == $dest_id) {
        $destination_to_edit = $dest;
        break;
    }
}
if (!$destination_to_edit) { die('Không tìm thấy destination.'); }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Destination: <?= htmlspecialchars(ucfirst($destination_to_edit['id'])) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2>Sửa Destination: <?= htmlspecialchars(ucfirst($destination_to_edit['id'])) ?></h2>
    <hr>
    <form action="save.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= htmlspecialchars($destination_to_edit['id']) ?>">
        <input type="hidden" name="file_type" value="destinations">

        <div class="mb-3">
            <label class="form-label">Video nền hiện tại</label>
            <p><code><?= htmlspecialchars($destination_to_edit['background_video']) ?></code></p>
            <video src="../<?= htmlspecialchars($destination_to_edit['background_video']) ?>" width="300" controls></video>
        </div>
        <div class="mb-3">
            <label for="background_video_file" class="form-label">Tải video nền mới</label>
            <input class="form-control" type="file" id="background_video_file" name="background_video_file" accept="video/mp4">
            <div class="form-text">Chọn video mới nếu bạn muốn thay đổi.</div>
        </div>
        
        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
</body>
</html>