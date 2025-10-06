document.addEventListener("DOMContentLoaded", function () {
	const root = document.getElementById('tour-cao-cap-container');
	if (!root || typeof toursData === 'undefined') return;

	const carouselEl = root.querySelector('.react-3d-carousel .carousel');
	const prevBtn = root.querySelector('.react-3d-carousel .prev');
	const nextBtn = root.querySelector('.react-3d-carousel .next');
	const numberEl = root.querySelector('.hn__content__tour-cao-cap .box-title .number');
	const nameEl = root.querySelector('.hn__content__tour-cao-cap .box-title .name');
	const descEl = root.querySelector('.hn__content__tour-cao-cap .body .desc');
	const linkEl = root.querySelector('.hn__content__tour-cao-cap .body .detail-link');
	const carouselWrapper = root.querySelector('.react-3d-carousel');

    const state = {
        total: toursData.length,
        currentIndex: 0,
        isAnimating: false,
        figureWidth: 0,
        figures: []
    };

    function createFigures() {
        carouselEl.innerHTML = toursData.map((tour, index) => `
            <figure data-index="${index}" style="opacity: 0;">
                <img src="${tour.card_image}" alt="${tour.name}" />
            </figure>
        `).join('');
        state.figures = Array.from(carouselEl.querySelectorAll('figure'));
    }

    function measureFigureWidth() {
        const figureEl = state.figures[0];
        if (figureEl && figureEl.offsetWidth > 0) {
            state.figureWidth = figureEl.offsetWidth;
        } else {
            const rect = carouselWrapper?.getBoundingClientRect();
            if (rect && rect.width) {
                state.figureWidth = window.innerWidth <= 768 ? rect.width / 1.5 : rect.width / 2;
            }
        }
    }

    function updateCarouselLayout() {
        const N = state.total;
        const TILT_ANGLE_DEG = 60;
        const SIDE_SCALE = 0.85;
        const CENTER_SCALE = 0.9;
        const SIDE_X_OFFSET_PERCENT = 70;
        const SIDE_Z_OFFSET = -150;
        const tiltRad = TILT_ANGLE_DEG * (Math.PI / 180);

        state.figures.forEach((figure) => {
            const i = parseInt(figure.dataset.index);
            const isCenter = (i === state.currentIndex);
            const isLeft = (i === (state.currentIndex - 1 + N) % N);
            const isRight = (i === (state.currentIndex + 1) % N);

            let opacity = 0,
                scale = SIDE_SCALE,
                rotateY = 0,
                translateX = 0,
                translateZ = SIDE_Z_OFFSET - 200,
                transformOrigin = '50% 50%';

            if (isCenter) {
                opacity = 1;
                scale = CENTER_SCALE;
                rotateY = 0;
                translateX = 0;
                translateZ = 300;
            } else if (isLeft) {    
                opacity = 1;
                rotateY = tiltRad; 
                translateX = - (SIDE_X_OFFSET_PERCENT / 100) * state.figureWidth;
                translateZ = SIDE_Z_OFFSET;
                transformOrigin = 'left center'; 
            } else if (isRight) {
                opacity = 1;
                rotateY = -tiltRad; 
                translateX = (SIDE_X_OFFSET_PERCENT / 100) * state.figureWidth;
                translateZ = SIDE_Z_OFFSET;
                transformOrigin = 'right center'; 
            }

            figure.style.transform = `translate(-50%, -50%) 
                                      translateX(${translateX}px) 
                                      translateZ(${translateZ}px) 
                                      rotateY(${rotateY}rad) 
                                      scale(${scale})`;
            figure.style.transformOrigin = transformOrigin;
            figure.style.opacity = opacity;
        });
    }
    
    function updateTextContent() {
        const tour = toursData[state.currentIndex];
        numberEl.textContent = String(state.currentIndex + 1).padStart(2, '0');
        nameEl.textContent = tour.name;
        descEl.textContent = tour.description_short;
        linkEl.href = `tour-detail.php?id=${tour.id}`;
    }
    
    function navigate(direction) {
        if (state.isAnimating) return;
        state.isAnimating = true;

        state.currentIndex = (state.currentIndex + direction + state.total) % state.total;
        
        updateCarouselLayout();
        updateTextContent();

        setTimeout(() => {
            state.isAnimating = false;
        }, 600);
    }

    function setupEventListeners() {
        prevBtn.addEventListener('click', () => navigate(-1));
        nextBtn.addEventListener('click', () => navigate(1));

        let dragStartX = null;
        carouselWrapper.addEventListener('pointerdown', (e) => {
            dragStartX = e.clientX;
            carouselWrapper.style.cursor = 'grabbing';
            carouselWrapper.setPointerCapture(e.pointerId);
        });

        carouselWrapper.addEventListener('pointerup', (e) => {
            carouselWrapper.style.cursor = 'grab';
            if (dragStartX !== null) {
                const deltaX = e.clientX - dragStartX;
                const threshold = 50;
                if (Math.abs(deltaX) > threshold) {
                    navigate(deltaX < 0 ? 1 : -1);
                }
            }
            dragStartX = null;
            carouselWrapper.releasePointerCapture(e.pointerId);
        });

        window.addEventListener('resize', () => {
            measureFigureWidth();
            updateCarouselLayout();
        });
    }

    function initialize() {
        createFigures();
        measureFigureWidth();
        updateCarouselLayout();
        updateTextContent();
        setupEventListeners();

        let autoPlayInterval = setInterval(() => navigate(1), 4000);
        carouselWrapper.addEventListener('mouseenter', () => clearInterval(autoPlayInterval));
        carouselWrapper.addEventListener('mouseleave', () => {
            clearInterval(autoPlayInterval);
            autoPlayInterval = setInterval(() => navigate(1), 4000);
        });
    }

    initialize();
});