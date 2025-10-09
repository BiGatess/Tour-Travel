<?php 
    $tours_json_string = file_get_contents('data/tours.json');
    $all_tours = json_decode($tours_json_string, true);

    $destinations_json_string = file_get_contents('data/destinations.json');
    $all_destinations = json_decode($destinations_json_string, true);

    $destinations_map = [];
    if (is_array($all_destinations)) {
        foreach ($all_destinations as $destination) {
            $destinations_map[$destination['id']] = $destination;
        }
    }

    $page_data_for_js = [];
    $counter = 1;
    if (is_array($all_tours)) {
        foreach ($all_tours as $tour) {
            $background_video = $destinations_map[$tour['id']]['background_video'] ?? 'images/SAPA.mp4';

            $page_data_for_js[] = [
                'number' => str_pad($counter, 2, '0', STR_PAD_LEFT),
                'title' => $tour['name'], 
                'description' => $tour['description_short'],
                'link' => 'tour-detail.php?id=' . $tour['id'],
                'duration' => $tour['duration'],
                'centerImage' => $tour['card_image'],
                'background_video' => $background_video
            ];
            $counter++;
        }
    }
    
    $body_class = 'page-home'; 
    include 'partials/header.php'; 
?>

<video autoplay loop muted playsinline class="background-video">
    <source src="<?= htmlspecialchars($page_data_for_js[0]['background_video'] ?? 'images/SAPA.mp4') ?>" type="video/mp4">
</video>

<main class="tour-slider-section">
    <div class="content-container">
        <div class="left-column">
            <div class="timeline" id="timeline"></div>

            <div class="tour-info">
                <div class="number fadeable" id="tour-number"></div>
                <h2 class="title fadeable" id="tour-title"></h2>
                <p class="description fadeable" id="tour-description"></p>
                <a href="#" class="details-button fadeable" id="tour-link">Thông tin chi tiết</a>
            </div>
        </div>

        <div class="right-column">
            <div class="circular-slider-wrapper">
                <div class="circles">
                    <div class="circle circle1"></div>
                    <div class="circle circle2"></div>
                </div>
                <div class="pagination-tour" id="slider-wrapper">
                </div>
                <div class="slider-nav">
                    <button id="prev-btn" aria-label="Previous Tour">↑</button>
                    <button id="next-btn" aria-label="Next Tour">↓</button>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const tourData = <?php echo json_encode($page_data_for_js, JSON_UNESCAPED_UNICODE); ?>;
</script>

<?php 
    include 'partials/footer.php'; 
?>