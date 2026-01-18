document.addEventListener("DOMContentLoaded", function () {

    // ----------- User Button Toggle --------------
    let userBtn = document.getElementById("user-btn");
    let profileDetail = document.getElementById("profile-detail");

    if (userBtn && profileDetail) {
        userBtn.addEventListener("click", function () {
            profileDetail.classList.toggle("active");
        });

        document.addEventListener("click", function (event) {
            if (!userBtn.contains(event.target) && !profileDetail.contains(event.target)) {
                profileDetail.classList.remove("active");
            }
        });
    }

});





document.addEventListener("DOMContentLoaded", () => {
  const heroSection = document.querySelector(".hero-section");

  const shoes = [
    {
      tagline: "Unleash Your Style,Step Into Confidence",
      alt: "Nike Air Max Black/Red",
      src: "images/hero.png",
      bg: `linear-gradient(135deg, var(--main-color), #5a1aa5, var(--accent-color))`
    },
    {
      tagline: "Step Into Style, One Step at a Time",
      alt: "Nike Air Max Red/White",
      src: "images/hero1.png",
      bg: `linear-gradient(135deg, #6f2ca5, #8a4fff, var(--accent-light))`
    },
    {
      tagline: "Elevate Comfort, Redefine Performance",
      alt: "Nike Air Max White/Purple",
      src: "images/hero3.png",
      bg: `linear-gradient(135deg, var(--accent-color), #9933cc, var(--accent-light))`
    }
  ];

  heroSection.style.backgroundSize = "300% 300%";
  heroSection.style.position = "relative";
  heroSection.style.overflow = "hidden";
  heroSection.style.animation = "gradientShift 20s ease infinite";

  const style = document.createElement('style');
  style.textContent = `
    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-30px); }
    }
    @keyframes pulse {
      0%, 100% { opacity: 0.3; transform: scale(1); }
      50% { opacity: 0.6; transform: scale(1.1); }
    }
  `;
  document.head.appendChild(style);

  const circles = [
    { size: 200, top: 10, left: 5, color: "var(--accent-light)", delay: 0, animation: "float" },
    { size: 150, top: 60, right: 10, color: "#6f2ca5", delay: 2000, animation: "pulse" },
    { size: 180, bottom: 20, left: 15, color: "var(--accent-color)", delay: 4000, animation: "float" },
    { size: 120, bottom: 70, right: 20, color: "#9933cc", delay: 6000, animation: "pulse" }
  ];

  circles.forEach((c) => {
    const circle = document.createElement("div");
    circle.style.position = "absolute";
    circle.style.borderRadius = "50%";
    circle.style.opacity = "0.3";
    circle.style.width = `${c.size}px`;
    circle.style.height = `${c.size}px`;
    circle.style.background = `radial-gradient(circle at 30% 30%, ${c.color}, transparent 70%)`;
    circle.style.pointerEvents = "none";
    circle.style.zIndex = "0";

    if (c.top !== undefined) circle.style.top = `${c.top}%`;
    if (c.left !== undefined) circle.style.left = `${c.left}%`;
    if (c.bottom !== undefined) circle.style.bottom = `${c.bottom}%`;
    if (c.right !== undefined) circle.style.right = `${c.right}%`;

    circle.style.animation = `${c.animation} ${20 + Math.random() * 10}s ease-in-out infinite`;
    circle.style.animationDelay = `${c.delay}ms`;

    heroSection.appendChild(circle);
  });

  const mainShoe = document.getElementById("mainShoe");
  const tagline = document.getElementById("tagline");
  const variants = document.querySelectorAll(".variant");
  let currentIndex = 0;

  function changeShoe(index) {
    mainShoe.classList.remove("show");
    setTimeout(() => {
      mainShoe.src = shoes[index].src;
      mainShoe.alt = shoes[index].alt;
      tagline.innerHTML = shoes[index].tagline;
      heroSection.style.background = shoes[index].bg;
      mainShoe.classList.add("show");
    }, 300);
    variants.forEach((v, i) => v.classList.toggle("active", i === index));
    currentIndex = index;
  }

  variants.forEach((variant, i) => {
    variant.addEventListener("click", () => changeShoe(i));
  });

  setInterval(() => {
    const next = (currentIndex + 1) % shoes.length;
    changeShoe(next);
  }, 3000);

  mainShoe.classList.add("show");
});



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
