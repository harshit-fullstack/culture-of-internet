// for documents

var swiper = new Swiper(".mySwipers", {
    slidesPerView: 3,
    spaceBetween: 50,
    autoplay: {
        dealy: 2000,
        disableOnInteraction: false
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    breakpoints:{
        0:{
            slidesPerView:1,
        },
        520:{
            slidesPerView:2,
        },
        950:{
            slidesPerView:3,
        },
    },
});

//  for documents js 

const thumbnails = document.querySelectorAll('.thumbnail');
const modal = document.querySelector('.image-modal');
const modalContent = document.getElementById('modal-image');
const closeButton = document.querySelector('.close-button');

thumbnails.forEach(thumbnail => {
    thumbnail.addEventListener('click', () => {
        modal.style.display = 'block';
        modalContent.src = thumbnail.src;
    });
});

closeButton.addEventListener('click', () => {
    modal.style.display = 'none';
});

window.addEventListener('click', (event) => {
    if (event.target === modal) {
        modal.style.display = 'none';
    }
});