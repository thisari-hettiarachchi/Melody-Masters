document.addEventListener("DOMContentLoaded", function () {
    // ----------- Image Slider --------------
    const imgBox = document.querySelector('.slider-container');
    const sliderSlides = document.querySelectorAll('.sliderBox'); // Renamed variable to avoid conflict
    let i = 0;

    if (sliderSlides.length > 0) {
        sliderSlides[i].classList.add('active');
    }

    function nextSlide() {
        sliderSlides[i].classList.remove('active');
        i = (i + 1) % sliderSlides.length;
        sliderSlides[i].classList.add('active');
    }

    function prevSlide() {
        sliderSlides[i].classList.remove('active');
        i = (i - 1 + sliderSlides.length) % sliderSlides.length;
        sliderSlides[i].classList.add('active');
    }

    // ----------- User Button Toggle --------------
    let userBtn = document.getElementById("user-btn");
    let profileDetail = document.getElementById("profile-detail");

    if (userBtn && profileDetail) {
        userBtn.addEventListener("click", function (event) {
            event.stopPropagation(); // Prevent closing when clicking inside the button
            profileDetail.classList.toggle("active");
        });

        document.addEventListener("click", function (event) {
            if (!userBtn.contains(event.target) && !profileDetail.contains(event.target)) {
                profileDetail.classList.remove("active");
            }
        });
    }

    // ----------- Manual Navigation for Testimonial Slider --------------
    let testimonialSlides = document.querySelectorAll(".slide-col");
    let indicators = document.querySelectorAll(".indicator .btn1");
    let index = 0;

    function showSlide() {
        testimonialSlides.forEach((slide, i) => {
            if (i === index) {
                slide.style.opacity = "1";
                slide.style.display = "flex";
            } else {
                slide.style.opacity = "0";
                slide.style.display = "none";
            }
        });

        indicators.forEach((btn, i) => {
            btn.classList.toggle("active", i === index);
        });
    }

    let autoSlide = setInterval(() => {
        index = (index + 1) % testimonialSlides.length;
        showSlide();
    }, 3000);

    // Initial Call to show the first slide
    showSlide();
});
