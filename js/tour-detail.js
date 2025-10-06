document.addEventListener('DOMContentLoaded', function () {

    // --- 1 ---
    const timelineContainer = document.querySelector('.new-timeline-slider');
    const milestones = document.querySelectorAll('.timeline-milestone');
    const timelineNavigation = document.querySelector('.timeline-navigation');
    const timelineContentWrapper = document.getElementById('timeline-content-wrapper');
    const timelineImage = document.getElementById('timeline-image');
    const timelineDesc = document.getElementById('timeline-desc');
    
    let currentTimelineIndex = 0;
    let timelineInterval;

    function updateTimeline(index) {
        const milestone = milestones[index];
        if (!milestone || !timelineContentWrapper || !timelineNavigation) return;

        const newImage = milestone.dataset.image;
        const newDesc = milestone.dataset.desc;

        timelineImage.style.opacity = 0;
        timelineDesc.style.opacity = 0;

        setTimeout(() => {
            timelineImage.src = newImage;
            timelineDesc.textContent = newDesc;
            timelineImage.style.opacity = 1;
            timelineDesc.style.opacity = 1;
        }, 300);

        const containerRect = timelineContainer.getBoundingClientRect();
        const milestoneRect = milestone.getBoundingClientRect();

        const milestoneCenterX_viewport = milestoneRect.left + (milestoneRect.width / 2);
        const targetX = milestoneCenterX_viewport - containerRect.left;
        const contentWidth = timelineContentWrapper.offsetWidth;
        let newLeft = targetX - (contentWidth / 2);
        timelineContentWrapper.style.transform = `translateX(${newLeft}px)`;
        milestones.forEach(m => m.classList.remove('active'));
        milestone.classList.add('active');
        currentTimelineIndex = index;
    }

    // Xử lý khi click
    milestones.forEach(milestone => {
        milestone.addEventListener('click', () => {
            const index = parseInt(milestone.dataset.index, 10);
            updateTimeline(index);
            clearInterval(timelineInterval);
            startTimelineAutoplay();
        });
    });

    // Hàm tự động chạy
    function startTimelineAutoplay() {
        setTimeout(() => {
            updateTimeline(currentTimelineIndex);
            timelineInterval = setInterval(() => {
                let nextIndex = (currentTimelineIndex + 1) % milestones.length;
                updateTimeline(nextIndex);
            }, 5000);
        }, 100);
    }

    if (milestones.length > 0) {
        startTimelineAutoplay();
    }
    
    window.addEventListener('resize', () => {
        clearTimeout(window.resizedFinished);
        window.resizedFinished = setTimeout(function(){
            updateTimeline(currentTimelineIndex);
        }, 250);
    });

    // --- 2 ---
    const dayTabs = document.querySelectorAll('.day-tab');
    dayTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const target = document.querySelector(tab.dataset.target);
            dayTabs.forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.itinerary-content').forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            target.classList.add('active');
        });
    });

    // --- 3 ---
    const suggestedSlider = document.getElementById('suggested-tours-slider');
    if (suggestedSlider) {
        new Splide(suggestedSlider, {
            type: 'loop',
            drag: 'free',
            focus: 'center',
            perPage: 2, 
            gap: '2rem',
            autoScroll: {
                speed: 1,
                pauseOnHover: true,
                pauseOnFocus: false,
            },
            arrows: false,
            pagination: false,
            breakpoints: {
                992: { perPage: 2 },
                768: { perPage: 1 },
            },
        }).mount(window.splide.Extensions); 
    }
});