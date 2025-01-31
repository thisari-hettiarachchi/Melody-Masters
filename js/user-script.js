const imgBox = document.querySelector('.slider-container');
const slides = document.querySelectorAll('.sliderBox'); // Use querySelectorAll
let i = 0;

// Ensure the first slide is active
slides[i].classList.add('active');

function nextSlide() {
    slides[i].classList.remove('active');
    i = (i + 1) % slides.length;  // Correct cycle logic
    slides[i].classList.add('active');
}

function prevSlide() {
    slides[i].classList.remove('active');
    i = (i - 1 + slides.length) % slides.length;  // Prevent negative index
    slides[i].classList.add('active');
}





/*----------Testimonial--------------*/
const btn = document.getElementsByClassName('btn1');
const slide = document.getElementById('slide');

btn[0].onclick = function () {
    slide.style.transform = "translateX(0px)";
    for (var i = 0; i < 4; i++) {
        btn[i].classList.remove("active");
    }
    this.classList.add("active");
};

btn[1].onclick = function () {
    slide.style.transform = "translateX(-800px)";
    for (var i = 0; i < 4; i++) {
        btn[i].classList.remove("active");
    }
    this.classList.add("active");
};

btn[2].onclick = function () {
    slide.style.transform = "translateX(-1600px)";
    for (var i = 0; i < 4; i++) {
        btn[i].classList.remove("active");
    }
    this.classList.add("active");
};

btn[3].onclick = function () {
    slide.style.transform = "translateX(-2400px)";
    for (var i = 0; i < 4; i++) {
        btn[i].classList.remove("active");
    }
    this.classList.add("active");
};






document.addEventListener("DOMContentLoaded", function() {
    let userBtn = document.getElementById("user-btn");
    let profileDetail = document.getElementById("profile-detail");

    userBtn.addEventListener("click", function() {
        profileDetail.classList.toggle("active");
    });

    // Close profile if clicked outside
    document.addEventListener("click", function(event) {
        if (!userBtn.contains(event.target) && !profileDetail.contains(event.target)) {
            profileDetail.classList.remove("active");
        }
    });
});