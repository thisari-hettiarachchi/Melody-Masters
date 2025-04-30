document.addEventListener("DOMContentLoaded", function () {
    // ----------- Image Slider --------------
    const slides = document.querySelectorAll('.sliderBox');
    let imgIndex = 0;

    if (slides.length > 0) {
        slides[imgIndex].classList.add('active');
    }

    function nextSlide() {
        slides[imgIndex].classList.remove('active'); 
        imgIndex = (imgIndex + 1) % slides.length;  
        slides[imgIndex].classList.add('active');  
    }

    function prevSlide() {
        slides[imgIndex].classList.remove('active'); 
        imgIndex = (imgIndex - 1 + slides.length) % slides.length; 
        slides[imgIndex].classList.add('active'); 
    }

    document.querySelector('.next').addEventListener('click', nextSlide);
    document.querySelector('.prev').addEventListener('click', prevSlide);

    // ----------- User Button Toggle --------------
    let userBtn = document.getElementById("user-btn");
    let profileDetail = document.getElementById("profile-detail");

    if (userBtn && profileDetail) {
        userBtn.addEventListener("click", function (event) {
            profileDetail.classList.toggle("active");
        });

        document.addEventListener("click", function (event) {
            if (!userBtn.contains(event.target) && !profileDetail.contains(event.target)) {
                profileDetail.classList.remove("active");
            }
        });
    }

    // ----------- Testimonial Slider --------------
    const testslides = document.querySelectorAll(".slide-col");
    const indicators = document.querySelectorAll(".indicator .btn1");
    let testimonialIndex = 0;
    const totalSlides = testslides.length;

    function showTestimonialSlide() {
        testslides.forEach((slide, i) => {
            if (i === testimonialIndex) {
                slide.style.display = "flex";
                slide.style.opacity = "1";
                slide.style.zIndex = "1";
            } else {
                slide.style.display = "none";
                slide.style.opacity = "0";
                slide.style.zIndex = "0";
            }
        });

        indicators.forEach((btn, i) => {
            btn.classList.toggle("active", i === testimonialIndex);
        });
    }

    let autoTestimonialSlide = setInterval(() => {
        testimonialIndex = (testimonialIndex + 1) % totalSlides;
        showTestimonialSlide();
    }, 3000);

    function resetTestimonialTimer() {
        clearInterval(autoTestimonialSlide);
        autoTestimonialSlide = setInterval(() => {
            testimonialIndex = (testimonialIndex + 1) % totalSlides;
            showTestimonialSlide();
        }, 4000);
    }

    indicators.forEach((btn, i) => {
        btn.addEventListener("click", () => {
            testimonialIndex = i;
            showTestimonialSlide();
            resetTestimonialTimer();
        });
    });

    showTestimonialSlide();
});
