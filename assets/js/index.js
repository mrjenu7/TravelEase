const carousel = document.querySelector('.carousel');
const prevBtn = document.getElementById('prev');
const nextBtn = document.getElementById('next');
let counter = 0;
const size = carousel.children[0].clientWidth;
const intervalTime = 3000; // 3 seconds

// Function to move to the next slide
function nextSlide() {
  if (counter >= carousel.children.length - 1) {
    counter = 0; // Reset counter to 0 if reached the last slide
  } else {
    counter++;
  }
  carousel.style.transform = 'translateX(' + (-size * counter) + 'px)';
}

// Function to move to the previous slide
function prevSlide() {
  if (counter <= 0) {
    counter = carousel.children.length - 1; // Set counter to last slide index
  } else {
    counter--;
  }
  carousel.style.transform = 'translateX(' + (-size * counter) + 'px)';
}

// Event listeners for previous and next buttons
nextBtn.addEventListener('click', nextSlide);
prevBtn.addEventListener('click', prevSlide);

// Function to automatically move to the next slide every 3 seconds
function autoSlide() {
  setInterval(() => {
    nextSlide();
  }, intervalTime);
}

// Start automatic sliding
autoSlide();
