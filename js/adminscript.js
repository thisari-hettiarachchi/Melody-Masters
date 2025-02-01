document.addEventListener("DOMContentLoaded", () => {

    document.querySelector('#user-btn').onclick = () => {
        profile?.classList.toggle('active');
        searchform?.classList.remove('active');
        navbar?.classList.remove('active');
    };

    document.querySelector('#search-btn').onclick = () => {
        searchform?.classList.toggle('active');
        profile?.classList.remove('active');
        navbar?.classList.remove('active');
    };

    document.querySelector('#menu-btn').onclick = () => {
        navbar?.classList.toggle('active');
        profile?.classList.remove('active');
        searchform?.classList.remove('active');
    };

});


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

function resetTimer() {
    clearInterval(autoSlide);
    autoSlide = setInterval(() => {
        index = (index + 1) % testimonialSlides.length;
        showSlide();
    }, 3000);
}

// Initial Call to show the first slide
showSlide();



