document.addEventListener("DOMContentLoaded", function () {
    // ----------- Image Slider --------------
    const slides = document.querySelectorAll('.sliderBox');
    let imgIndex = 0;

    if (slides.length > 0) {
        slides[imgIndex].classList.add('active');
    }

    function nextImageSlide() {
        slides[imgIndex].classList.remove('active'); 
        imgIndex = (imgIndex + 1) % slides.length;  
        slides[imgIndex].classList.add('active');  
    }

    function prevImageSlide() {
        slides[imgIndex].classList.remove('active'); 
        imgIndex = (imgIndex - 1 + slides.length) % slides.length; 
        slides[imgIndex].classList.add('active'); 
    }

    document.querySelector('.next')?.addEventListener('click', nextImageSlide);
    document.querySelector('.prev')?.addEventListener('click', prevImageSlide);

    // ----------- User Button Toggle --------------
    let userBtn = document.getElementById("user-btn");
    let profileDetail = document.getElementById("profile-detail");

    if (userBtn && profileDetail) {
        userBtn.addEventListener("click", function (event) {
            event.stopPropagation();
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
    const slideCols = document.querySelectorAll(".slide-col");
    let testimonialIndex = 0;
    const slideWidth = 800; // Must match CSS width

    // Set slide row width dynamically
    if (slideRow && slideCols.length > 0) {
        slideRow.style.width = `${slideCols.length * slideWidth}px`;
    }

    function showTestimonialSlide(index) {
        if (!slideRow) return;
        slideRow.style.transform = `translateX(-${index * slideWidth}px)`;

        indicators.forEach((btn, i) => {
            btn.classList.toggle("active", i === index);
        });

        console.log("Showing slide:", index);
    }

    function nextTestimonialSlide() {
        testimonialIndex = (testimonialIndex + 1) % slideCols.length;
        showTestimonialSlide(testimonialIndex);
    }

    // Auto-play every 4 seconds
    let interval = setInterval(nextTestimonialSlide, 4000);

    // Indicator button click
    indicators.forEach((btn, i) => {
        btn.addEventListener("click", () => {
            testimonialIndex = i;
            showTestimonialSlide(i);
            clearInterval(interval);
            interval = setInterval(nextTestimonialSlide, 4000);
        });
    });

    // Initial slide
    showTestimonialSlide(testimonialIndex);


    const slide = document.querySelector('.carousel-slide');
    const next = document.querySelector('.next');
    const prev = document.querySelector('.prev');
    let scrollAmount = 0;

    next.addEventListener('click', () => {
        slide.scrollBy({ left: 300, behavior: 'smooth' });
    });

    prev.addEventListener('click', () => {
        slide.scrollBy({ left: -300, behavior: 'smooth' });
    });

});