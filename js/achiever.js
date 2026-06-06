var swiper = new Swiper(".mySwiper", {
  slidesPerView: 1,
  spaceBetween: 10,
  loop: true,
  speed: 4000, // Slower speed for continuous effect
  autoplay: {
    delay: 0, // No delay between slides
    disableOnInteraction: false,
  },
  allowTouchMove: false, // Optional: disables dragging
  breakpoints: {
    768: {
      slidesPerView: 4,
      spaceBetween: 20
    }
  }
});
