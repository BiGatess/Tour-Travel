<?php
$tours_data = [
    'danang' => [
        'id' => 'danang',
        'name' => 'TP. Đà Nẵng',
        'description_short' => 'Được mệnh danh là "thành phố đáng sống nhất Việt Nam" nhờ không gian xanh – sạch – đẹp và sự phát triển năng động. Nơi đây nổi bật với những bãi biển tuyệt mỹ như Mỹ Khê, Non Nước...',
        'card_image' => 'images/danang-cente.png',
    ],
    'sapa' => [
        'id' => 'sapa',
        'name' => 'Tour Sapa',
        'description_short' => 'Sapa – viên ngọc quý của vùng núi Tây Bắc – từ lâu đã trở thành điểm đến lý tưởng cho những ai yêu thích thiên nhiên, muốn khám phá văn hóa bản địa và tìm kiếm không khí trong lành.',
        'card_image' => 'images/sapa-cente.jpg',
    ],
    'dalat' => [
        'id' => 'dalat',
        'name' => 'Tour Đà Lạt',
        'description_short' => 'Đà Lạt nằm trên cao nguyên Lâm Viên, được ví như “tiểu Paris giữa lòng Việt Nam” với khí hậu se lạnh quanh năm, cảnh quan thiên nhiên hữu tình và không gian lãng mạn.',
        'card_image' => 'images/dalat-cente.jpg',
    ],
    'phuquoc' => [
        'id' => 'phuquoc',
        'name' => 'Tour Phú Quốc',
        'description_short' => 'Phú Quốc là hòn đảo lớn nhất Việt Nam, được mệnh danh là \'đảo ngọc\' với vẻ đẹp hoang sơ, bãi biển trong xanh, cát trắng mịn và những rạn san hô đầy màu sắc.',
        'card_image' => 'images/phuquoc-cente.jpg',
    ],
    'halong' => [
        'id' => 'halong',
        'name' => 'Tour Hạ Long',
        'description_short' => 'Vịnh Hạ Long, di sản thiên nhiên thế giới được UNESCO công nhận, là một điểm đến không thể bỏ qua với hàng ngàn hòn đảo đá vôi hùng vĩ và làn nước xanh như ngọc.',
        'card_image' => 'images/halong-cente.jpeg',
    ],
];

$premium_tours = [];
$counter = 1;
foreach ($tours_data as $tour) {
    $tour['number'] = str_pad($counter, 2, '0', STR_PAD_LEFT);
    $premium_tours[] = $tour;
    $counter++;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Cao Cấp</title>

    <link rel="stylesheet" href="css/destinations.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
        header .navbar-nav .nav-link:hover { color: #fbd431; }
        header .navbar-nav .nav-link.active { color: #fbd431 !important; }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top p-4">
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

    <div id="tour-cao-cap-container" class="hn__tour-cao-cap">
        <video autoplay muted loop playsinline>
            <source src="images/NEN.mp4" type="video/mp4">
        </video>

        <!-- 3D -->
        <div class="hn__carousel-tour-cao-cap">
            <section class="react-3d-carousel">
                <div class="carousel">
                </div>
                <div class="prev" aria-label="Previous" title="Previous"></div>
                <div class="next" aria-label="Next" title="Next"></div>
            </section>
        </div>

        <div class="hn__content__tour-cao-cap">
            <div class="box-title">
                <p class="number">01</p>
                <h2 class="name">Tên tour</h2>
            </div>
            <div class="body">
                <p class="desc">Mô tả tour sẽ hiển thị tại đây.</p>
                <a class="detail-link" href="#" target="_self">Thông tin chi tiết</a>
            </div>
        </div>
    </div>

    <script>
        const toursData = <?php echo json_encode(array_values($premium_tours)); ?>;
    </script>

    <script src="js/destinations.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
