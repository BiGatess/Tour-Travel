<?php
session_start();
if (!isset($_SESSION['is_admin_logged_in']) || $_SESSION['is_admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$tours = json_decode(file_get_contents('../data/tours.json'), true);
$destinations = json_decode(file_get_contents('../data/destinations.json'), true);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Tour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
    <?php include 'partials/sidebar.php'; ?>
    <div id="main-content">
        <h1 class="mb-4">Danh Sách</h1>
        
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card dashboard-card">
                    <div class="card-header"><i class="fas fa-plane-departure me-2"></i>Quản lý Tours</div>
                    <div class="list-group list-group-flush">
                        <?php if (is_array($tours)): foreach ($tours as $tour): ?>
                            <div class="list-group-item">
                                <span><?= htmlspecialchars($tour['name']) ?></span>
                                <a href="edit_tour.php?id=<?= htmlspecialchars($tour['id']) ?>" class="btn btn-sm btn-outline-primary edit-btn">Sửa <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>
            </div>

            <!-- <div class="col-lg-6">
                <div class="card dashboard-card">
                    <div class="card-header"><i class="fas fa-map-marked-alt me-2"></i>Quản lý Destinations</div>
                    <div class="list-group list-group-flush">
                        <?php if (is_array($destinations)): foreach ($destinations as $destination): ?>
                            <div class="list-group-item">
                                <span><?= htmlspecialchars(ucfirst($destination['id'])) ?></span>
                                <a href="edit_destination.php?id=<?= htmlspecialchars($destination['id']) ?>" class="btn btn-sm btn-outline-primary edit-btn">Sửa <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>