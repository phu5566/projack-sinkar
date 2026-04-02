let slideIndex = 1;
showSlides(slideIndex);

// Auto play: ປ່ຽນຮູບທຸກໆ 3 ນາທີ (180,000 ມິນລິວິນາທີ)
setInterval(() => {
    plusSlides(1);
}, 3000); // ປ່ຽນຄ່າເປັນ 180000 ສໍາລັບ 3 ນາທີ

function plusSlides(n) {
    showSlides(slideIndex += n);
}

function currentSlide(n) {
    showSlides(slideIndex = n);
}

function showSlides(n) {
    let i;
    let slides = document.getElementsByClassName("mySlides");
    let dots = document.getElementsByClassName("dot");
    
    if (n > slides.length) {slideIndex = 1}    
    if (n < 1) {slideIndex = slides.length}
    
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";  
    }
    
    for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" active", "");
    }
    
    slides[slideIndex-1].style.display = "block";  
    if (dots.length > 0) {
        dots[slideIndex-1].className += " active";
    }
}

const carousel = document.getElementById('productCarousel');
let scrollAmount = 0;
const step = 250; // ໄລຍະການເລື້ອນແຕ່ລະເທື່ອ

function autoScroll() {
    const maxScroll = carousel.scrollWidth - carousel.parentElement.clientWidth;
    
    if (scrollAmount >= maxScroll) {
        scrollAmount = 0; // ຖ້າຮອດທ້າຍໃຫ້ກັບມາເລີ່ມໃໝ່
    } else {
        scrollAmount += step;
    }
    
    carousel.style.transform = `translateX(-${scrollAmount}px)`;
}

// ໃຫ້ມັນເລື່ອນທຸກໆ 4 ວິນາທີ (4000ms)
setInterval(autoScroll, 4000);

let featuredIndex = 0;
const items = document.querySelectorAll('.featured-item');

function autoPlayFeatured() {
    // ເອົາ class active ອອກຈາກທຸກອັນ
    items.forEach(item => item.classList.remove('active'));
    
    featuredIndex++;
    if (featuredIndex >= items.length) {
        featuredIndex = 0;
    }
    
    // ເພີ່ມ class active ໃຫ້ໂຕປັດຈຸບັນ
    items[featuredIndex].classList.add('active');
}

// ໃຫ້ປ່ຽນທຸກໆ 5 ວິນາທີ (5000ms)
setInterval(autoPlayFeatured, 5000);