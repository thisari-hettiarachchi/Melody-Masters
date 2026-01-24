
document.addEventListener("DOMContentLoaded", function () {

    // ----------- User Button Toggle --------------
    let userBtn = document.getElementById("user-btn");
    let profileDetail = document.getElementById("profile-detail");

    if (userBtn && profileDetail) {
        userBtn.addEventListener("click", function (e) {
            e.stopPropagation();
            profileDetail.classList.toggle("active");
        });

        document.addEventListener("click", function (event) {
            if (!userBtn.contains(event.target) && !profileDetail.contains(event.target)) {
                profileDetail.classList.remove("active");
            }
        });
    }

    // ----------- Testimonial Slider --------------
    const slideRow = document.getElementById("slide");
    const testimonialIndicators = document.querySelectorAll(".indicator .btn1");
    const testSlides = document.querySelectorAll(".slide-col");
    let testimonialIndex = 0;

    if (slideRow && testSlides.length > 0) {

        function showTestimonialSlide(index) {
            const slideWidth = testSlides[0].offsetWidth;
            slideRow.style.transform = `translateX(-${index * slideWidth}px)`;

            testimonialIndicators.forEach((btn, i) => {
                btn.classList.toggle("active", i === index);
            });
        }

        function nextTestimonial() {
            testimonialIndex = (testimonialIndex + 1) % testimonialIndicators.length;
            showTestimonialSlide(testimonialIndex);
        }

        let testimonialInterval = setInterval(nextTestimonial, 4000);

        testimonialIndicators.forEach((btn, i) => {
            btn.addEventListener("click", () => {
                testimonialIndex = i;
                showTestimonialSlide(i);
                clearInterval(testimonialInterval);
                testimonialInterval = setInterval(nextTestimonial, 4000);
            });
        });

        showTestimonialSlide(testimonialIndex);
    }

    // ----------- Hero Image Slider --------------
    const slides = document.querySelectorAll('.slide');
    const indicators = document.querySelectorAll('.slide-indicators .indicator');
    let currentSlide = 0;

    if (slides.length > 0) {

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            indicators.forEach(indicator => indicator.classList.remove('active'));

            slides[index].classList.add('active');
            indicators[index].classList.add('active');
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        setInterval(nextSlide, 4000);

        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                currentSlide = index;
                showSlide(currentSlide);
            });
        });
    }

});

