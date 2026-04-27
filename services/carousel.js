const carouselSlides = document.querySelector(".carousel-slides");
const slides = carouselSlides.querySelectorAll(".slide");
let slideIndex = 0;

function nextSlide() {
  slideIndex === slides.length - 1 ? (slideIndex = 0) : slideIndex++;
  const slideWidth = slides[0].getBoundingClientRect().width;
  carouselSlides.style.transform = `translateX(-${slideWidth * slideIndex}px)`;
}

function prevSlide() {
  slideIndex === 0 ? (slideIndex = slides.length - 1) : slideIndex--;
  const slideWidth = slides[0].getBoundingClientRect().width;
  carouselSlides.style.transform = `translateX(-${slideWidth * slideIndex}px)`;
}

function indexSlide(index) {
  slideIndex = index;
  const slideWidth = slides[0].getBoundingClientRect().width;
  carouselSlides.style.transform = `translateX(-${slideWidth * slideIndex}px)`;
}