document.addEventListener("DOMContentLoaded", function () {
    // ----------- Image Slider --------------
    const slides = document.querySelectorAll('.sliderBox');
    let i = 0;

    // Initially set the first slide as active
    if (slides.length > 0) {
        slides[i].classList.add('active');
    }

    // Next slide function
    function nextSlide() {
        slides[i].classList.remove('active');  // Remove the active class from current slide
        i = (i + 1) % slides.length;  // Move to the next slide, loop back to 0 if at end
        slides[i].classList.add('active');  // Add the active class to the next slide
    }

    // Previous slide function
    function prevSlide() {
        slides[i].classList.remove('active');  // Remove the active class from current slide
        i = (i - 1 + slides.length) % slides.length;  // Move to the previous slide, loop back to last if at start
        slides[i].classList.add('active');  // Add the active class to the previous slide
    }

    // Bind next and prev buttons to the respective functions
    document.querySelector('.next').addEventListener('click', nextSlide);
    document.querySelector('.prev').addEventListener('click', prevSlide);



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

    // ----------- Testimonial Slide --------------
    let slideCols = document.querySelectorAll(".slide-col");
    let indicators = document.querySelectorAll(".indicator .btn1");
    let index = 0;

    function showSlide() {
        slideCols.forEach((slide, i) => {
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
        index = (index + 1) % slideCols.length;
        showSlide();
    }, 3000);

    function resetTimer() {
        clearInterval(autoSlide);
        autoSlide = setInterval(() => {
            index = (index + 1) % slideCols.length;
            showSlide();
        }, 4000);
    }

    showSlide();
});
