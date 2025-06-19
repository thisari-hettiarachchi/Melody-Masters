document.addEventListener("DOMContentLoaded", function () {
    // ----------- Testimonial Slider --------------
    const slideRow = document.getElementById("slide");
    const indicators = document.querySelectorAll(".indicator .btn1");
    const test_slides = document.querySelectorAll(".slide-col");
    let testimonialIndex = 0;

    function showTestimonialSlide(index) {
        const slideWidth = test_slides[0].offsetWidth;
        slideRow.style.transform = `translateX(-${index * slideWidth}px)`;

        indicators.forEach((btn, i) => {
            btn.classList.toggle("active", i === index);
        });
    }

    function nextTestimonial() {
        testimonialIndex = (testimonialIndex + 1) % indicators.length;
        showTestimonialSlide(testimonialIndex);
    }

    let testimonialInterval = setInterval(nextTestimonial, 4000);

    indicators.forEach((btn, i) => {
        btn.addEventListener("click", () => {
            testimonialIndex = i;
            showTestimonialSlide(i);
            clearInterval(testimonialInterval);
            testimonialInterval = setInterval(nextTestimonial, 4000);
        });
    });

    showTestimonialSlide(testimonialIndex);


});
