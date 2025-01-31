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