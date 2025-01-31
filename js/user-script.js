document.addEventListener("DOMContentLoaded", function () {
    // ----------- Image Slider --------------
    const imgBox = document.querySelector('.slider-container');
    const slides = document.querySelectorAll('.sliderBox');
    let i = 0;

    if (slides.length > 0) {
        slides[i].classList.add('active');
    }

    function nextSlide() {
        slides[i].classList.remove('active');
        i = (i + 1) % slides.length;
        slides[i].classList.add('active');
    }

    function prevSlide() {
        slides[i].classList.remove('active');
        i = (i - 1 + slides.length) % slides.length;
        slides[i].classList.add('active');
    }

    // ----------- Testimonial Slider --------------
    const btns = document.querySelectorAll('.btn1');
    const slide = document.getElementById('slide');

    if (btns.length > 0 && slide) {
        btns.forEach((btn, index) => {
            btn.addEventListener("click", function () {
                slide.style.transform = `translateX(-${index * 800}px)`;

                btns.forEach(b => b.classList.remove("active"));
                btn.classList.add("active");
            });
        });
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
});
