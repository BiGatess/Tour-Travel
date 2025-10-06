<?php 
    $body_class = 'page-home'; 
    include 'partials/header.php'; 
?>

<video autoplay loop muted playsinline class="background-video">
    <source src="images/SAPA.mp4" type="video/mp4">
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

<?php 
    include 'partials/footer.php'; 
?>