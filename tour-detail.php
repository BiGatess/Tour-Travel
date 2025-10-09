<?php
$json_string = file_get_contents('data/tours.json');
$all_tours = json_decode($json_string, true);

$tours_data = [];
foreach ($all_tours as $tour_item) {
    $tours_data[$tour_item['id']] = $tour_item;
}

$current_tour_id = $_GET['id'] ?? 'sapa';

if (!isset($tours_data[$current_tour_id])) {
    $current_tour_id = 'sapa';
}

$tour = $tours_data[$current_tour_id];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết <?= htmlspecialchars($tour['name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/splide-core.min.css">
    <link rel="stylesheet" href="css/tour-detail.css">
    
    <style>
        header .navbar {
        background: transparent !important;
        backdrop-filter: none;
        padding-top: 1rem;
        padding-bottom: 1rem;
        }

        header .navbar-nav .nav-link {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            color: #ffffff;
            text-transform: uppercase;
            position: relative;
            padding-left: 1rem;
            padding-right: 1rem;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.7);
        }

        header .navbar-nav .nav-link:hover {
            color: #fbd431;
        }

        header .navbar-nav .nav-link.active {
            color: #fbd431 !important;
        }
    </style>
    </head>
<body>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark p-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <img src="https://placehold.co/40x40/ffffff/000000?text=T" alt="Logo T-Trip" style="border-radius: 50%;">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'index.php') echo 'active'; ?>" href="index.php">
                            Đặt Tour
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'tour-detail.php') echo 'active'; ?>" href="tour-detail.php">
                            Chi Tiết Tour
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'destinations.php') echo 'active'; ?>" href="destinations.php">
                            Tour Cao Cấp
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">VI</a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="#">EN</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<div class="video-background">
        <video autoplay muted loop playsinline>
            <source src="images/NEN.mp4" type="video/mp4">
        </video>
        <div class="video-overlay"></div>
    </div>

    <div class="container main-container">
        <header class="tour-header">
            <p class="text-uppercase sub-heading">Thông tin chi tiết</p>
            <h1><?= htmlspecialchars($tour['name']) ?> <i class="fa-regular fa-circle-play"></i></h1>
            <p class="header-description">
                <?= htmlspecialchars($tour['description_short']) ?> <a href="#">Xem chi tiết</a>
            </p>
        </header>

        <section class="new-timeline-slider">
            <div id="timeline-content-wrapper" class="timeline-content-wrapper">
                <div class="timeline-image-box">
                    <img id="timeline-image" src="<?= htmlspecialchars($tour['timeline'][0]['image']) ?>" alt="Timeline image">
                </div>
                <div class="timeline-description-box">
                    <p id="timeline-desc"><?= htmlspecialchars($tour['timeline'][0]['desc']) ?></p>
                </div>
            </div>
            <div class="timeline-navigation">
                <div class="timeline-line"></div>
                <?php foreach($tour['timeline'] as $index => $point): ?>
                <div class="timeline-milestone <?= $index == 0 ? 'active' : '' ?>" 
                     data-index="<?= $index ?>" 
                     data-image="<?= htmlspecialchars($point['image']) ?>" 
                     data-desc="<?= htmlspecialchars($point['desc']) ?>">
                    <div class="dot"></div>
                    <div class="label"><?= htmlspecialchars($point['name']) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <div class="row g-4 content-below-timeline">
            <div class="col-lg-8">
                <section class="content-card itinerary">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                        <div class="tour-meta">
                            <i class="fa-regular fa-clock"></i> Thời gian: <strong><?= htmlspecialchars($tour['duration']) ?></strong>
                        </div>
                        <div class="tour-meta">
                            <i class="fa-solid fa-tag"></i> Chỉ với: <strong class="price"><?= htmlspecialchars($tour['price']) ?></strong>
                        </div>
                    </div>
                    <div class="itinerary-tabs">
                         <?php $day_index = 0; ?>
                         <?php foreach ($tour['itinerary'] as $day => $activities): ?>
                         <button class="day-tab <?= $day_index == 0 ? 'active' : '' ?>" data-target="#day-<?= $day_index + 1 ?>">
                             <?= strtoupper(htmlspecialchars($day)) ?>
                         </button>
                         <?php $day_index++; ?>
                         <?php endforeach; ?>
                    </div>
                    <div class="itinerary-content-container mt-4">
                        <?php $day_index = 0; ?>
                        <?php foreach ($tour['itinerary'] as $day => $activities): ?>
                        <div id="day-<?= $day_index + 1 ?>" class="itinerary-content <?= $day_index == 0 ? 'active' : '' ?>">
                            <?php if ($tour['itinerary_layout'] == 'columns'): ?>
                                <div class="row">
                                    <?php 
                                        $activities_per_col = ceil(count($activities) / 3);
                                        $columns = array_chunk($activities, $activities_per_col);
                                    ?>
                                    <?php foreach($columns as $col_activities): ?>
                                    <div class="col-md-4">
                                        <ul>
                                            <?php foreach($col_activities as $activity): ?>
                                                <li><?= htmlspecialchars($activity) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else:  ?>
                                <ul>
                                    <?php foreach ($activities as $activity): ?>
                                        <li><?= htmlspecialchars($activity) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                        <?php $day_index++; ?>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>

            <div class="col-lg-4">
                <aside class="sidebar">
                    <div class="sidebar-card">
                        <h3 class="text-center">ĐẶT TOUR NÀY NGAY!</h3>
                        <button class="btn btn-primary w-100 btn-book" data-bs-toggle="modal" data-bs-target="#bookingModal">ĐẶT TOUR NGAY</button>
                    </div>
                    <div class="sidebar-card">
                        <h5>CHIA SẺ TRẢI NGHIỆM CHUYẾN ĐІ</h5>
                        <div class="d-flex align-items-center mb-3">
                            <div>
                                <p class="text-muted small mb-0">Vy 02/08/2025 10:14</p>
                            </div>
                        </div>
                        <p class="review-text">Tour tổ chức rất chuyên nghiệp, hướng dẫn viên thân thiện, nhiệt tình. Lịch trình hợp lý, không bị gò bó dồn dập, đồ ăn ngon và đa dạng. Tôi sẽ giới thiệu cho bạn bè tham gia.</p>
                        <div class="review-gallery">
                            <img src="images/sapa-center.jpg" alt="gallery 1">
                            <img src="images/dalat-center.jpg" alt="gallery 2">
                            <img src="images/halong-center.jpg" alt="gallery 3">
                            <img src="images/phuquoc-center.jpg" alt="gallery 4">
                        </div>
                        <div class="d-flex justify-content-between mt-3 review-actions">
                            <a href="#">Chia sẻ trải nghiệm thực tế</a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>

        <section class="suggested-tours mt-5">
            <h2 class="text-center">HOẶC THAM KHẢO 1 SỐ TOUR KHÁC NHÉ!</h2>
            <div id="suggested-tours-slider" class="splide mt-4">
                <div class="splide__track">
                    <ul class="splide__list">
                         <?php foreach ($tours_data as $suggest_tour): ?>
                             <?php if ($suggest_tour['id'] != $current_tour_id): ?>
                                 <li class="splide__slide">
                                     <div class="tour-card">
                                         <img src="<?= htmlspecialchars($suggest_tour['card_image']) ?>" alt="<?= htmlspecialchars($suggest_tour['title']) ?>">
                                         <div class="card-body">
                                             <div>
                                                 <h5><?= htmlspecialchars($suggest_tour['name']) ?></h5>
                                                 <p><i class="fa-regular fa-clock"></i> <?= htmlspecialchars($suggest_tour['duration']) ?></p>
                                             </div>
                                             <a href="tour-detail.php?id=<?= htmlspecialchars($suggest_tour['id']) ?>" class="details-link">
                                                 <span>Chi tiết</span> 
                                                 <i class="fa-solid fa-arrow-right"></i>
                                             </a>
                                         </div>
                                     </div>
                                 </li>
                             <?php endif; ?>
                         <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </section>
    </div>

<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <form action="#" method="POST" class="booking-form">
            
            <div class="mb-3">
                <label for="tour-select" class="form-label">CHỌN TOUR</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-flag"></i></span>
                    <select class="form-select" id="tour-select" name="tour_name">
                        <?php foreach($all_tours as $tour_option): ?>
                            <option value="<?= htmlspecialchars($tour_option['id']) ?>" <?= ($tour_option['id'] == $current_tour_id) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($tour_option['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="customer-name" class="form-label">TÊN KHÁCH HÀNG</label>
                <div class="input-group">
                     <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input type="text" class="form-control" id="customer-name" name="customer_name" placeholder="Họ và Tên" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="customer-phone" class="form-label">SỐ ĐIỆN THOẠI (ZALO)</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                    <input type="tel" class="form-control" id="customer-phone" name="customer_phone" placeholder="+84" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col">
                     <label for="adult-count" class="form-label">SỐ LƯỢNG KHÁCH: NGƯỜI LỚN</label>
                     <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-person"></i></span>
                        <input type="number" class="form-control" id="adult-count" name="adults" value="1" min="1">
                    </div>
                </div>
                <div class="col">
                    <label for="child-count" class="form-label">TRẺ EM</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-child"></i></span>
                        <input type="number" class="form-control" id="child-count" name="children" value="0" min="0">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="start-date" class="form-label">THỜI GIAN (NGÀY KHỞI HÀNH)</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-calendar-days"></i></span>
                    <input type="date" class="form-control" id="start-date" name="start_date" required>
                </div>
            </div>
            
             <div class="mb-4">
                <label for="hotel-select" class="form-label">GIÁ TOUR VÀ LƯU TRÚ</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-hotel"></i></span>
                    <select class="form-select" id="hotel-select" name="hotel_option">
                        <option value="1_sao" selected>KHÁCH SẠN 1 SAO</option>
                        <option value="2_sao">KHÁCH SẠN 2 SAO</option>
                        <option value="3_sao">KHÁCH SẠN 3 SAO</option>
                        <option value="4_sao">KHÁCH SẠN 4 SAO</option>
                        <option value="5_sao">KHÁCH SẠN 5 SAO</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-submit-booking w-100">GỬI YÊU CẦU ĐẶT TOUR</button>

        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/splide.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide-extension-auto-scroll@0.5.3/dist/js/splide-extension-auto-scroll.min.js"></script>
<script src="js/tour-detail.js"></script>
</body>
</html>