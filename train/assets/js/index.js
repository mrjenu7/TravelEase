const carousel = document.querySelector('.carousel');
const prevBtn = document.getElementById('prev');
const nextBtn = document.getElementById('next');
let counter = 0;
const size = carousel.children[0].clientWidth;

nextBtn.addEventListener('click', () => {
    if (counter >= carousel.children.length - 1) return;
    counter++;
    carousel.style.transform = 'translateX(' + (-size * counter) + 'px)';
});

prevBtn.addEventListener('click', () => {
    if (counter <= 0) return;
    counter--;
    carousel.style.transform = 'translateX(' + (-size * counter) + 'px)';
});


// Add a click event listener to the profile icon
document.querySelector('.profile-icon').addEventListener('click', function() {
  // Toggle the display of the dropdown menu
  document.querySelector('.dropdown-content').style.display =
    document.querySelector('.dropdown-content').style.display === 'none' ? 'block' : 'none';
});