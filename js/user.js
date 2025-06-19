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

    document.querySelector('.slider-next')?.addEventListener('click', nextSlide);
    document.querySelector('.slider-prev')?.addEventListener('click', prevSlide);

    let slideInterval = setInterval(nextSlide, 500);

    const slider = document.querySelector('.slider');
    if (slider) {
        slider.addEventListener('mouseenter', () => clearInterval(slideInterval));
        slider.addEventListener('mouseleave', () => {
            slideInterval = setInterval(nextSlide, 5000);
        });
    }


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
    const slideRow = document.querySelector(".slide-row");
    const indicators = document.querySelectorAll(".indicator .btn1");
    let testimonialIndex = 0;

    function showSlide(index) {
        const slideWidth = 800; // match .slide-col width
        slideRow.style.transform = `translateX(-${index * slideWidth}px)`;

        indicators.forEach((btn, i) => {
            btn.classList.toggle("active", i === index);
        });
    }

    function nextTestimonial() {
        testimonialIndex = (testimonialIndex + 1) % indicators.length;
        showSlide(testimonialIndex);
    }

    let interval = setInterval(nextTestimonial, 4000);

    indicators.forEach((btn, i) => {
        btn.addEventListener("click", () => {
            testimonialIndex = i;
            showSlide(i);
            clearInterval(interval);
            interval = setInterval(nextTestimonial, 4000);
        });
    });

    showSlide(testimonialIndex); 

});
