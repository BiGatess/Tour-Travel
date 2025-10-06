document.addEventListener('DOMContentLoaded', function() {
    if (!document.body.classList.contains('page-home')) return;

    const tourData = [
        { 
            title: "Phú Quốc", 
            description: "Phú Quốc là hòn đảo lớn nhất Việt Nam, được mệnh danh là 'đảo ngọc' với vẻ đẹp hoang sơ, bãi biển xanh, cát trắng và khí hậu trong lành...", 
            link: "tour-detail.php?id=phuquoc", 
            duration: "4 Ngày 3 Đêm", 
            centerImage: "images/phuquoc-center.jpg"
        },
        { 
            title: "Hạ Long", 
            description: "Vịnh Hạ Long, di sản thiên nhiên thế giới được UNESCO công nhận, là một điểm đến không thể bỏ qua với hàng ngàn hòn đảo đá vôi hùng vĩ...", 
            link: "tour-detail.php?id=halong",
            duration: "2 Ngày 1 Đêm", 
            centerImage: "images/halong-center.jpg"
        },
        { 
            title: "Đà Lạt", 
            description: "Đà Lạt nằm trên cao nguyên Lâm Viên, được ví như “tiểu Paris giữa lòng Việt Nam” với khí hậu se lạnh quanh năm, cảnh quan thiên nhiên hữu tình...", 
            link: "tour-detail.php?id=dalat",
            duration: "2 ngày 1 đêm", 
            centerImage: "images/dalat-center.jpg"
        },
        { 
            title: "Sapa", 
            description: "Sapa – viên ngọc quý của vùng núi Tây Bắc – từ lâu đã trở thành điểm đến lý tưởng cho những ai yêu thích thiên nhiên, muốn khám phá văn hóa...", 
            link: "tour-detail.php?id=sapa",
            duration: "2 Ngày 1 Đêm", 
            centerImage: "images/sapa-center.jpg"
        },
        { 
            title: "Sapa", 
            description: "Sapa – viên ngọc quý của vùng núi Tây Bắc – từ lâu đã trở thành điểm đến lý tưởng cho những ai yêu thích thiên nhiên, muốn khám phá văn hóa...", 
            link: "tour-detail.php?id=sapa",
            duration: "2 Ngày 1 Đêm", 
            centerImage: "images/sapa-center.jpg"
        },
        { 
            title: "Đà Nẵng", 
            description: "Được mệnh danh là 'thành phố đáng sống nhất Việt Nam' nhờ không gian xanh – sạch – đẹp và sự phát triển năng động...", 
            link: "tour-detail.php?id=danang",
            duration: "2 Ngày 1 Đêm", 
            centerImage: "images/DANANG-1.png"
        }
        
    ];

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
        updateTextContent(0, true);
    }

    function updateTextContent(index, isInitial = false) {
        if (!isInitial) {
            allFadeableEls.forEach(el => el.classList.add('fade-out'));
        }
        setTimeout(() => {
            const currentTour = tourData[index];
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
        updateTextContent(nextIndex);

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
        updateTextContent(prevIndex);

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
                updateSliderPositions(newIndex);
                updateTextContent(newIndex);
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