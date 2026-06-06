// Initialize the GSAP animations
gsap.registerPlugin(ScrollTrigger);

// Scroll animations for sections
const sections = document.querySelectorAll("section");

sections.forEach((section) => {
  gsap.from(section, {
    duration: 1,
    opacity: 0,
    y: 50,
    scrollTrigger: {
      trigger: section,
      start: "top 80%",
      toggleActions: "play none none reverse",
    },
  });
});

// Navbar toggle functionality
const menuToggle = document.querySelector('.menu-toggle');
const navMenu = document.querySelector('nav ul');

menuToggle.addEventListener('click', () => {
  navMenu.classList.toggle('active');
});
