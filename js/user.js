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
  
  heroSection.style.background = `
    linear-gradient(135deg, 
      #79559cff 0%, 
      #764ba2 25%, 
      #432561ff 50%, 
      #764ba2 75%, 
      #380f61ff 100%
    )
  `;
  heroSection.style.backgroundSize = "400% 400%";
  heroSection.style.position = "relative";
  heroSection.style.overflow = "hidden";
  
  heroSection.style.animation = "gradientShift 15s ease infinite";
  
  const style = document.createElement('style');
  style.textContent = `
    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      25% { transform: translateY(-20px) rotate(5deg); }
      50% { transform: translateY(-40px) rotate(0deg); }
      75% { transform: translateY(-20px) rotate(-5deg); }
    }
    
    @keyframes pulse {
      0%, 100% { opacity: 0.3; transform: scale(1); }
      50% { opacity: 0.6; transform: scale(1.1); }
    }
    
    @keyframes drift {
      0% { transform: translateX(0px) translateY(0px); }
      25% { transform: translateX(30px) translateY(-30px); }
      50% { transform: translateX(60px) translateY(0px); }
      75% { transform: translateX(30px) translateY(30px); }
      100% { transform: translateX(0px) translateY(0px); }
    }
  `;
  document.head.appendChild(style);
  
  const circles = [
    { size: 200, top: 10, left: 5, color: "#b372f3ff", delay: 0, animation: "float" },
    { size: 150, top: 60, right: 10, color: "#9668c4ff", delay: 2000, animation: "pulse" },
    { size: 180, bottom: 20, left: 15, color: "#854cbeff", delay: 4000, animation: "drift" },
    { size: 120, bottom: 70, right: 20, color: "#a17ec4ff", delay: 6000, animation: "float" },
    { size: 250, top: 30, left: 70, color: "#bc8ee9ff", delay: 8000, animation: "pulse" },
    { size: 100, top: 80, left: 80, color: "#9485a3ff", delay: 10000, animation: "drift" }
  ];
  
  circles.forEach((c) => {
    const circle = document.createElement("div");
    circle.style.position = "absolute";
    circle.style.borderRadius = "50%";
    circle.style.opacity = "0.4";
    circle.style.width = `${c.size}px`;
    circle.style.height = `${c.size}px`;
    circle.style.background = `radial-gradient(circle at 30% 30%, ${c.color}, transparent 70%)`;
    circle.style.pointerEvents = "none";
    circle.style.zIndex = "1";
    circle.style.filter = "blur(1px)";
    
    if (c.top !== undefined) circle.style.top = `${c.top}%`;
    if (c.left !== undefined) circle.style.left = `${c.left}%`;
    if (c.bottom !== undefined) circle.style.bottom = `${c.bottom}%`;
    if (c.right !== undefined) circle.style.right = `${c.right}%`;
    
    heroSection.appendChild(circle);
    
    circle.style.animation = `${c.animation} ${20 + Math.random() * 10}s ease-in-out infinite`;
    circle.style.animationDelay = `${c.delay}ms`;
  });
  
  for (let i = 0; i < 15; i++) {
    const smallCircle = document.createElement("div");
    smallCircle.style.position = "absolute";
    smallCircle.style.width = `${20 + Math.random() * 40}px`;
    smallCircle.style.height = smallCircle.style.width;
    smallCircle.style.borderRadius = "50%";
    smallCircle.style.pointerEvents = "none";
    smallCircle.style.zIndex = "2";
    
    const colors = [
      'var(--white-alpha-40)', 
      'var(--white-alpha-25)', 
      'var(--accent-light)', 
      'var(--red-opacity)',
      'var(--main-color)',
      'var(--accent-color)'
    ];
    
    const selectedColor = colors[Math.floor(Math.random() * colors.length)];
    const opacity = 0.2 + Math.random() * 0.3;
    
    smallCircle.style.background = `radial-gradient(circle, ${selectedColor}, transparent 60%)`;
    smallCircle.style.opacity = opacity;
    
    smallCircle.style.top = `${Math.random() * 100}%`;
    smallCircle.style.left = `${Math.random() * 100}%`;
    
    smallCircle.style.animation = `pulse ${3 + Math.random() * 4}s ease-in-out infinite`;
    smallCircle.style.animationDelay = `${Math.random() * 5000}ms`;
    
    heroSection.appendChild(smallCircle);
  }
  
  const shoes = [
    { tagline: "Where Quality <br> Meets Your Soul", alt: "Nike Air Max Black/Red", src: "images/hero.png" },
    { tagline: "Step Into Style, <br> One Step at a Time", alt: "Nike Air Max Red/White", src: "images/hero1.png" },
    { tagline: "Elevate Comfort, <br> Redefine Performance", alt: "Nike Air Max White/Purple", src: "images/hero3.png" }
  ];
  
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
  }, 8000);
  
  mainShoe.classList.add("show");
});