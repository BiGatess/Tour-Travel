document.addEventListener('DOMContentLoaded', function() {
    if (!document.body.classList.contains('page-home') || typeof tourData === 'undefined' || tourData.length === 0) return;

    const totalSlides = tourData.length;
    let currentIndex = 0;
    let isAnimating = false;
    const DURATION = 700; 

    const sliderWrapper = document.getElementById('slider-wrapper');
    const timeline = document.getElementById('timeline');
    const tourNumberEl = document.getElementById('tour-number');
    const tourTitleEl = document.getElementById('tour-title');
    const tourDescriptionEl = document.getElementById('tour-description');
    const tourLinkEl = document.getElementById('tour-link');
    const allFadeableEls = document.querySelectorAll('.fadeable');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const backgroundVideo = document.querySelector('.background-video');

    function init() {
        if (!sliderWrapper || !timeline) return;
        
        tourData.forEach((tour, index) => {
            const slideItem = document.createElement('div');
            slideItem.className = 'slide-item';
            slideItem.dataset.index = index;
            
            const slideContent = document.createElement('div');
            slideContent.className = 'slide-content';
            
            const img = document.createElement('img');
            img.src = tour.centerImage;
            img.alt = tour.title;
            
            const slideText = document.createElement('div');
            slideText.className = 'slide-text';
            slideText.innerHTML = `<div class="tour-name">${tour.title}</div><div class="tour-duration">${tour.duration}</div>`;
            
            slideContent.appendChild(img);
            slideContent.appendChild(slideText);
            slideItem.appendChild(slideContent);
            sliderWrapper.appendChild(slideItem);
            
            const dot = document.createElement('span');
            dot.className = 'timeline-dot';
            dot.dataset.index = index;
            timeline.appendChild(dot);
        });

        addEventListeners();
        updateSliderPositions(0);
        updateContent(0, true); // Đổi tên hàm
    }

    function updateContent(index, isInitial = false) {
        const currentTour = tourData[index];
        
        // Cập nhật video nền
        if (backgroundVideo && backgroundVideo.querySelector('source').src !== currentTour.background_video) {
            backgroundVideo.style.opacity = '0';
            setTimeout(() => {
                backgroundVideo.querySelector('source').src = currentTour.background_video;
                backgroundVideo.load();
                backgroundVideo.play();
                backgroundVideo.style.opacity = '1';
            }, 350);
        }

        // Cập nhật nội dung text
        if (!isInitial) {
            allFadeableEls.forEach(el => el.classList.add('fade-out'));
        }
        setTimeout(() => {
            tourNumberEl.textContent = currentTour.number;
            tourTitleEl.textContent = currentTour.title;
            tourDescriptionEl.textContent = currentTour.description;
            tourLinkEl.href = currentTour.link;
            allFadeableEls.forEach(el => el.classList.remove('fade-out'));
        }, isInitial ? 0 : 350);
    }
    
    function updateSliderPositions(newActiveIndex) {
        currentIndex = newActiveIndex;
        const slideItems = document.querySelectorAll('.slide-item');
        slideItems.forEach(slide => {
            const slideIndex = parseInt(slide.dataset.index);
            let pos = (slideIndex - currentIndex + totalSlides) % totalSlides;
            slide.dataset.position = `pos${pos + 1}`;
        });
        
        const dots = document.querySelectorAll('.timeline-dot');
        dots.forEach((dot, index) => dot.classList.toggle('active', index === currentIndex));
    }

    function stepNext() {
        if (isAnimating) return;
        isAnimating = true;

        const nextIndex = (currentIndex + 1) % totalSlides;
        updateContent(nextIndex);

        const activeSlide = sliderWrapper.querySelector('[data-position="pos1"]');
        if (activeSlide) activeSlide.dataset.position = 'pos7'; // Vị trí thoát ảo

        for (let i = 2; i <= totalSlides; i++) {
            const slide = sliderWrapper.querySelector(`[data-position="pos${i}"]`);
            if (slide) slide.dataset.position = `pos${i - 1}`;
        }
        
        setTimeout(() => {
            const slideToWrap = sliderWrapper.querySelector('[data-position="pos7"]');
            if(slideToWrap) {
                slideToWrap.classList.add('no-transition');
                slideToWrap.dataset.position = `pos${totalSlides}`;
                void slideToWrap.offsetHeight;
                slideToWrap.classList.remove('no-transition');
            }
            currentIndex = nextIndex;
            updateSliderPositions(currentIndex);
            isAnimating = false;
        }, DURATION);
    }
    
    function stepPrev() {
        if (isAnimating) return;
        isAnimating = true;

        const prevIndex = (currentIndex - 1 + totalSlides) % totalSlides;
        updateContent(prevIndex);

        const slideToWrap = sliderWrapper.querySelector(`[data-position="pos${totalSlides}"]`);
        if (slideToWrap) {
            slideToWrap.classList.add('no-transition');
            slideToWrap.dataset.position = 'pos0';
            void slideToWrap.offsetHeight;
            slideToWrap.classList.remove('no-transition');
        }

        requestAnimationFrame(() => {
            for (let i = totalSlides - 1; i >= 1; i--) {
                const slide = sliderWrapper.querySelector(`[data-position="pos${i}"]`);
                if (slide) slide.dataset.position = `pos${i + 1}`;
            }
            const enteringSlide = sliderWrapper.querySelector('[data-position="pos0"]');
            if(enteringSlide) enteringSlide.dataset.position = 'pos1';
        });

        setTimeout(() => {
            currentIndex = prevIndex;
            updateSliderPositions(currentIndex);
            isAnimating = false;
        }, DURATION);
    }

    function addEventListeners() {
        prevBtn.addEventListener('click', stepPrev);
        nextBtn.addEventListener('click', stepNext);
        
        document.querySelectorAll('.timeline-dot').forEach(dot => {
            dot.addEventListener('click', () => {
                if (isAnimating) return;
                const newIndex = parseInt(dot.dataset.index, 10);
                if (newIndex === currentIndex) return;
                updateSliderPositions(newIndex);
                updateContent(newIndex);
            });
        });
        
        let lastWheelTime = 0;
        const mainContent = document.querySelector('.tour-slider-section');
        if (mainContent) {
            mainContent.addEventListener('wheel', (e) => {
                e.preventDefault();
                const now = Date.now();
                if (now - lastWheelTime < DURATION + 100) return; 
                lastWheelTime = now;
                e.deltaY > 0 ? stepNext() : stepPrev();
            }, { passive: false });
        }
    }

    init();
});