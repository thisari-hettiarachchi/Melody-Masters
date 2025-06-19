document.addEventListener("DOMContentLoaded", function () {

    // ----------- Image Slider --------------
    const slides = document.querySelectorAll('.sliderBox');
    let imgIndex = 0;
    let slideInterval;

    function showImageSlide(index) {
        slides.forEach((slide) => {
            slide.classList.remove('active');
        });
        slides[index].classList.add('active');
    }

    function nextImageSlide() {
        imgIndex = (imgIndex + 1) % slides.length;
        showImageSlide(imgIndex);
    }

    function prevImageSlide() {
        imgIndex = (imgIndex - 1 + slides.length) % slides.length;
        showImageSlide(imgIndex);
    }

    function startImageSlideShow() {
        slideInterval = setInterval(nextImageSlide, 5000); // 5 seconds
    }

    function stopImageSlideShow() {
        clearInterval(slideInterval);
    }

    // Initialize image slider
    showImageSlide(imgIndex);
    startImageSlideShow();

    // Button controls
    document.querySelector('.slider-next')?.addEventListener('click', () => {
        stopImageSlideShow();
        nextImageSlide();
        startImageSlideShow();
    });

    document.querySelector('.slider-prev')?.addEventListener('click', () => {
        stopImageSlideShow();
        prevImageSlide();
        startImageSlideShow();
    });

    // Pause/resume on hover
    const slider = document.querySelector('.slider');
    if (slider) {
        slider.addEventListener('mouseenter', stopImageSlideShow);
        slider.addEventListener('mouseleave', startImageSlideShow);
    }

    // ----------- User Button Toggle --------------
    let userBtn = document.getElementById("user-btn");
    let profileDetail = document.getElementById("profile-detail");

    if (userBtn && profileDetail) {
        userBtn.addEventListener("click", function () {
            profileDetail.classList.toggle("active");
        });

        document.addEventListener("click", function (event) {
            if (!userBtn.contains(event.target) && !profileDetail.contains(event.target)) {
                profileDetail.classList.remove("active");
            }
        });
    }

});
