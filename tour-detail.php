<?php
$tours_data = [
    'sapa' => [
        'id' => 'sapa',
        'name' => 'TOUR SAPA',
        'title' => 'Sapa Yên Ả',
        'duration' => '2 ngày 1 đêm',
        'price' => '1.299.000 VNĐ/người',
        'description_short' => 'Tour Sapa – viên ngọc quý của vùng núi Tây Bắc. Giới thiệu Tour Sapa – viên ngọc quý của vùng núi Tây Bắc – từ lâu đã trở thành điểm đến...',
        'card_image' => 'images/sapa-center.jpg',
        'itinerary_layout' => 'columns',
        'timeline' => [
            ['name' => 'Thị trấn Sa Pa', 'image' => 'images/sapa_timeline_town.jpg', 'desc' => 'Khám phá trung tâm thị trấn Sapa với Nhà thờ Đá cổ kính, quảng trường trung tâm và thưởng thức ẩm thực đường phố đặc sắc.'],
            ['name' => 'Thung lũng Mường Hoa', 'image' => 'images/sapa_timeline_muonghoa.jfif', 'desc' => 'Dọc theo suối Mường Hoa, bạn sẽ được ngắm nhìn những thửa ruộng bậc thang đẹp như tranh vẽ, đặc biệt vào mùa lúa chín.'],
            ['name' => 'Núi Fansipan', 'image' => 'images/sapa_timeline_fansipan.jfif', 'desc' => 'Đỉnh núi cao nhất Đông Dương (3,143m), du khách có thể chinh phục bằng cáp treo Fansipan Legend và check-in "Nóc nhà Đông Dương".'],
            ['name' => 'Đèo Ô Quy Hồ', 'image' => 'images/sapa_timeline_oquyho.jfif', 'desc' => 'Một trong "tứ đại đỉnh đèo" của Việt Nam, nơi bạn có thể săn mây và ngắm hoàng hôn rực rỡ nhất vùng Tây Bắc.'],
            ['name' => 'Cầu Kính Rồng Mây', 'image' => 'images/sapa_timeline_caukinh.jpg', 'desc' => 'Trải nghiệm cảm giác mạnh khi đi trên cây cầu kính trong suốt, ngắm nhìn khung cảnh ngoạn mục bên dưới.']
        ],
        'itinerary' => [
            'Ngày 01' => ['Ăn sáng tại khách sạn.', 'Tham quan cáp treo chinh phục "Nóc nhà Đông Dương".', 'Check-in cột mốc Fansipan 3.143m, tham quan quần thể chùa trên núi.', 'Ăn trưa tại nhà hàng địa phương.', 'Tham quan Thung lũng Mường Hoa và ruộng bậc thang.', 'Mua sắm đặc sản tại chợ Sa Pa.', 'Mua sắm quà lưu niệm quanh chợ', 'Khởi hành về Hà Nội.', 'Kết thúc hành trình, chào tạm biệt.'],
            'Ngày 02' => ['Xe và HDV đón quý khách.', 'Khởi hành đi Sapa theo hướng cao tốc Nội Bài - Lào Cai.', 'Quý khách nghỉ ngơi, ăn trưa tại nhà hàng.', 'Tham quan bản Cát Cát.', 'Tìm hiểu văn hóa, phong tục độc đáo của người dân nơi đây.', 'Tham quan Thác nước Cát Cát và nhà máy thuỷ điện.', 'Dùng bữa tối tại nhà hàng.', 'Tự do khám phá Sapa về đêm.']
        ],
    ],
    'dalat' => [
        'id' => 'dalat',
        'name' => 'Tour Đà Lạt',
        'title' => 'Đà Lạt Mộng Mơ',
        'duration' => '2 ngày 1 đêm',
        'price' => '2.199.000 VNĐ/người',
        'description_short' => 'Đà Lạt, thành phố của những đồi thông reo, những hồ nước yên ả và những biệt thự cổ kính. Nơi đây là điểm đến lý tưởng cho những ai muốn tìm một chốn bình yên...',
        'card_image' => 'images/dalat-center.jpg',
        'itinerary_layout' => 'list',
        'timeline' => [
            ['name' => 'Hồ Xuân Hương', 'image' => 'images/dalat_timeline_xuanhuong.png', 'desc' => 'Trái tim của Đà Lạt, nơi bạn có thể dạo bộ, đạp xe hoặc chèo thuyền kayak, tận hưởng không khí trong lành và mát mẻ.'],
            ['name' => 'Đỉnh Langbiang', 'image' => 'images/dalat_timeline_langbiang.png', 'desc' => 'Chinh phục nóc nhà của Đà Lạt bằng xe jeep, ngắm toàn cảnh thành phố sương mù từ trên cao và nghe câu chuyện tình huyền thoại.'],
            ['name' => 'Ga Đà Lạt', 'image' => 'images/dalat_timeline_station.png', 'desc' => 'Nhà ga xe lửa cổ kính nhất Đông Dương với kiến trúc độc đáo, một địa điểm check-in không thể bỏ lỡ.'],
            ['name' => 'Vườn Hoa Thành Phố Đà Lạt', 'image' => 'images/vuon-hoa.png', 'desc' => 'Nơi trưng bày hàng trăm loài hoa khoe sắc thắm, là điểm đến không thể bỏ qua cho những ai yêu hoa.'],
            ['name' => 'Thác Datanla', 'image' => 'images/thac-datanla.png', 'desc' => 'Trải nghiệm hệ thống máng trượt xuyên rừng dài nhất Đông Nam Á và chiêm ngưỡng vẻ đẹp hùng vĩ của dòng thác.']
        ],
        'itinerary' => [
            'Ngày 01' => ['Đến sân bay Liên Khương, xe đón về trung tâm.', 'Nhận phòng khách sạn. Ăn trưa.', 'Chiều tham quan Vườn hoa thành phố, Dinh Bảo Đại.', 'Ăn tối, tự do khám phá chợ đêm Đà Lạt.'],
            'Ngày 02' => ['Ăn sáng.', 'Khám phá đỉnh Langbiang, Thung lũng Vàng.', 'Ăn trưa.', 'Chiều tham quan Ga Đà Lạt, trường Cao đẳng Sư phạm.', 'Ăn tối.'],
            'Ngày 03' => ['Ăn sáng.', 'Tự do mua sắm đặc sản tại chợ Đà Lạt.', 'Trả phòng, xe đưa ra sân bay.']
        ]
    ],
    'danang' => [
        'id' => 'danang',
        'name' => 'TP. Đà Nẵng',
        'title' => 'Thành phố đáng sống',
        'duration' => '2 ngày 1 đêm',
        'price' => '1.899.000 VNĐ/người',
        'description_short' => 'Khám phá Đà Nẵng, thành phố của những cây cầu huyền thoại, bãi biển Mỹ Khê quyến rũ và bán đảo Sơn Trà hoang sơ...',
        'card_image' => 'images/DANANG-1.png',
        'itinerary_layout' => 'list',
        'timeline' => [
            ['name' => 'Cầu Rồng', 'image' => 'images/CR.png', 'desc' => 'Biểu tượng của Đà Nẵng, chiêm ngưỡng màn trình diễn phun lửa, phun nước ấn tượng vào mỗi cuối tuần.'],
            ['name' => 'Bà Nà Hills', 'image' => 'images/BN.png', 'desc' => 'Khám phá Cầu Vàng nổi tiếng, làng Pháp cổ kính và tận hưởng không khí se lạnh như châu Âu.'],
            ['name' => 'Bán đảo Sơn Trà', 'image' => 'images/BDST.png', 'desc' => 'Viếng chùa Linh Ứng với tượng Phật Bà Quan Âm cao nhất Việt Nam và ngắm toàn cảnh thành phố.'],
            ['name' => 'Ngũ Hành Sơn', 'image' => 'images/NHS.png', 'desc' => 'Quần thể danh thắng với những ngọn núi đá vôi và hang động huyền bí, mang đậm giá trị văn hóa, lịch sử.'],
            ['name' => 'Bãi biển Mỹ Khê', 'image' => 'images/BBMK.png', 'desc' => 'Một trong những bãi biển quyến rũ nhất hành tinh với bờ cát trắng mịn và làn nước trong xanh.']
        ],
        'itinerary' => []
    ],
    'phuquoc' => [
        'id' => 'phuquoc',
        'name' => 'TOUR PHÚ QUỐC',
        'title' => 'Phú Quốc Đảo Ngọc',
        'duration' => '4 Ngày 3 Đêm',
        'price' => '3.599.000 VNĐ/người',
        'description_short' => 'Phú Quốc là hòn đảo lớn nhất Việt Nam, được mệnh danh là \'đảo ngọc\' với vẻ đẹp hoang sơ, bãi biển xanh, cát trắng và khí hậu trong lành...',
        'card_image' => 'images/phuquoc-center.jpg',
        'itinerary_layout' => 'list',
        'timeline' => [
            ['name' => 'Bãi Sao', 'image' => 'images/phuquoc_timeline_baisao.png', 'desc' => 'Thư giãn trên một trong những bãi biển đẹp nhất Phú Quốc với bờ cát trắng mịn như kem và làn nước trong xanh màu ngọc bích.'],
            ['name' => 'Cáp treo Hòn Thơm', 'image' => 'images/phuquoc_timeline_honthom.png', 'desc' => 'Trải nghiệm cáp treo vượt biển dài nhất thế giới, ngắm nhìn toàn cảnh các hòn đảo từ trên cao.'],
            ['name' => 'Grand World', 'image' => 'images/phuquoc_timeline_grandworld.png', 'desc' => 'Khám phá "Thành phố không ngủ" với những dãy nhà rực rỡ sắc màu, dòng sông Venice thơ mộng và các show diễn hoành tráng.'],
            ['name' => 'Nhà tù Phú Quốc', 'image' => 'images/nha-tu.png', 'desc' => 'Di tích lịch sử cấp quốc gia, nơi tái hiện lại những tội ác chiến tranh và tinh thần đấu tranh bất khuất của dân tộc.'],
            ['name' => 'Vườn tiêu', 'image' => 'images/vuon-tieu.png', 'desc' => 'Tham quan những vườn tiêu xanh bạt ngàn, tìm hiểu quy trình trồng và thu hoạch đặc sản nổi tiếng của đảo ngọc.']
        ],
        'itinerary' => [
            'Ngày 01' => ['Đến Phú Quốc, nhận phòng.', 'Tự do tắm biển tại Bãi Trường.', 'Tối khám phá chợ đêm Dinh Cậu.'],
            'Ngày 02' => ['Tham quan Nam đảo: Bãi Sao, nhà tù Phú Quốc.', 'Lặn ngắm san hô tại Hòn Thơm.', 'Trải nghiệm cáp treo Hòn Thơm.'],
            'Ngày 03' => ['Khám phá Bắc đảo: Grand World, VinWonders (tự túc).', 'Viếng đền thờ Nguyễn Trung Trực.', 'Tham quan vườn tiêu, nhà thùng nước mắm.'],
            'Ngày 04' => ['Tự do mua sắm.', 'Trả phòng, ra sân bay.']
        ]
    ],
    'halong' => [
        'id' => 'halong',
        'name' => 'TOUR HẠ LONG',
        'title' => 'Hạ Long Kỳ Vĩ',
        'duration' => '2 Ngày 1 Đêm',
        'price' => '2.499.000 VNĐ/người',
        'description_short' => 'Vịnh Hạ Long, di sản thiên nhiên thế giới được UNESCO công nhận, là một điểm đến không thể bỏ qua. Với hàng ngàn hòn đảo đá vôi lớn nhỏ...',
        'card_image' => 'images/halong-center.jpg',
        'itinerary_layout' => 'list',
        'timeline' => [
            ['name' => 'Du thuyền 5 sao', 'image' => 'images/halong_timeline_cruise.png', 'desc' => 'Trải nghiệm ngủ đêm trên du thuyền sang trọng, thưởng thức ẩm thực và ngắm bình minh, hoàng hôn trên vịnh.'],
            ['name' => 'Hang Sửng Sốt', 'image' => 'images/halong_timeline_cave.png', 'desc' => 'Một trong những hang động đẹp nhất Vịnh Hạ Long, khiến du khách phải sững sờ trước vẻ đẹp của thạch nhũ và măng đá.'],
            ['name' => 'Chèo Kayak', 'image' => 'images/halong_timeline_kayak.png', 'desc' => 'Tự mình chèo thuyền len lỏi qua các hòn đảo, khám phá những hang động và bãi biển hoang sơ, cảm nhận sự hùng vĩ của thiên nhiên.'],
            ['name' => 'Đảo Ti Tốp', 'image' => 'images/DTT.png', 'desc' => 'Leo lên đỉnh đảo để ngắm nhìn toàn cảnh vịnh từ trên cao hoặc thư giãn, bơi lội tại bãi biển hình vầng trăng độc đáo.'],
            ['name' => 'Làng chài Cửa Vạn', 'image' => 'images/LCVN.png', 'desc' => 'Khám phá cuộc sống của ngư dân trên những ngôi nhà nổi và tìm hiểu văn hóa biển đặc trưng.']
        ],
        'itinerary' => [
            'Ngày 01' => ['Xe đón tại Hà Nội, đến cảng Tuần Châu.', 'Làm thủ tục lên du thuyền, nhận phòng, ăn trưa.', 'Chiều tham quan Hang Sửng Sốt, chèo kayak hoặc tắm biển tại đảo Ti Tốp.', 'Ăn tối, tham gia câu mực đêm và nghỉ ngơi trên du thuyền.'],
            'Ngày 02' => ['Đón bình minh trên vịnh, tập Taichi.', 'Ăn sáng nhẹ.', 'Tham quan làng ngọc trai hoặc hang Luồn.', 'Ăn trưa trên du thuyền, trả phòng.', 'Xe đưa về lại Hà Nội.']
        ]
    ],
];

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
    <title>Chi tiết <?= $tour['name'] ?></title>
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
            <h1><?= $tour['name'] ?> <i class="fa-regular fa-circle-play"></i></h1>
            <p class="header-description">
                <?= $tour['description_short'] ?> <a href="#">Xem chi tiết</a>
            </p>
        </header>

        <section class="new-timeline-slider">
            <div id="timeline-content-wrapper" class="timeline-content-wrapper">
                <div class="timeline-image-box">
                    <img id="timeline-image" src="<?= $tour['timeline'][0]['image'] ?>" alt="Timeline image">
                </div>
                <div class="timeline-description-box">
                    <p id="timeline-desc"><?= $tour['timeline'][0]['desc'] ?></p>
                </div>
            </div>
            <div class="timeline-navigation">
                <div class="timeline-line"></div>
                <?php foreach($tour['timeline'] as $index => $point): ?>
                <div class="timeline-milestone <?= $index == 0 ? 'active' : '' ?>" 
                     data-index="<?= $index ?>" 
                     data-image="<?= $point['image'] ?>" 
                     data-desc="<?= htmlspecialchars($point['desc']) ?>">
                    <div class="dot"></div>
                    <div class="label"><?= $point['name'] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <div class="row g-4 content-below-timeline">
            <div class="col-lg-8">
                <section class="content-card itinerary">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                        <div class="tour-meta">
                            <i class="fa-regular fa-clock"></i> Thời gian: <strong><?= $tour['duration'] ?></strong>
                        </div>
                        <div class="tour-meta">
                            <i class="fa-solid fa-tag"></i> Chỉ với: <strong class="price"><?= $tour['price'] ?></strong>
                        </div>
                    </div>
                    <div class="itinerary-tabs">
                         <?php $day_index = 0; ?>
                         <?php foreach ($tour['itinerary'] as $day => $activities): ?>
                         <button class="day-tab <?= $day_index == 0 ? 'active' : '' ?>" data-target="#day-<?= $day_index + 1 ?>">
                             <?= strtoupper($day) ?>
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
                                                <li><?= $activity ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else:  ?>
                                <ul>
                                    <?php foreach ($activities as $activity): ?>
                                        <li><?= $activity ?></li>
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
                        <a href="#" class="btn btn-primary w-100 btn-book">ĐẶT TOUR NGAY</a>
                    </div>
                    <div class="sidebar-card">
                        <h5>CHIA SẺ TRẢI NGHIỆM CHUYẾN ĐI</h5>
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
                                         <img src="<?= $suggest_tour['card_image'] ?>" alt="<?= $suggest_tour['title'] ?>">
                                         <div class="card-body">
                                             <div>
                                                 <h5><?= $suggest_tour['name'] ?></h5>
                                                 <p><i class="fa-regular fa-clock"></i> <?= $suggest_tour['duration'] ?></p>
                                             </div>
                                             <a href="tour-detail.php?id=<?= $suggest_tour['id'] ?>" class="details-link">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/splide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide-extension-auto-scroll@0.5.3/dist/js/splide-extension-auto-scroll.min.js"></script>
    <script src="js/tour-detail.js"></script>
</body>
</html>