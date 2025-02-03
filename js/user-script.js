document.addEventListener("DOMContentLoaded", function () {
    // ----------- Image Slider --------------
    const slides = document.querySelectorAll('.sliderBox');
    let imgIndex = 0;

    // Initially set the first slide as active
    if (slides.length > 0) {
        slides[imgIndex].classList.add('active');
    }

    // Next slide function for the image slider
    function nextSlide() {
        slides[imgIndex].classList.remove('active'); 
        imgIndex = (imgIndex + 1) % slides.length;  
        slides[imgIndex].classList.add('active');  
    }

    // Previous slide function for the image slider
    function prevSlide() {
        slides[imgIndex].classList.remove('active'); 
        imgIndex = (imgIndex - 1 + slides.length) % slides.length; 
        slides[imgIndex].classList.add('active'); 
    }

    // Bind next and prev buttons for the image slider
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

    // ----------- Testimonial Slide --------------
    const slideCols = document.querySelectorAll(".slide-col");
    const indicators = document.querySelectorAll(".indicator .btn1");
    let testimonialIndex = 0;

    // Show the active testimonial slide
    function showTestimonialSlide() {
        slideCols.forEach((slide, i) => {
            if (i === testimonialIndex) {
                slide.classList.add('active');  // Show active slide
            } else {
                slide.classList.remove('active');  // Hide other slides
            }
        });

        // Update the active indicator
        indicators.forEach((btn, i) => {
            btn.classList.toggle("active", i === testimonialIndex);
        });
    }

    // Auto-slide every 3 seconds for the testimonial slide
    let autoTestimonialSlide = setInterval(() => {
        testimonialIndex = (testimonialIndex + 1) % slideCols.length;
        showTestimonialSlide();
    }, 3000);

    // Reset the timer for the testimonial slider when the user interacts
    function resetTestimonialTimer() {
        clearInterval(autoTestimonialSlide);
        autoTestimonialSlide = setInterval(() => {
            testimonialIndex = (testimonialIndex + 1) % slideCols.length;
            showTestimonialSlide();
        }, 4000);
    }

    // Initial display of the first testimonial slide
    showTestimonialSlide();
});




