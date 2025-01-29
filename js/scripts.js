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
