
const sideLinks = document.querySelectorAll('.sidebar .side-menu li a:not(.logout)');

sideLinks.forEach(item => {
    const li = item.parentElement;
    item.addEventListener('click', () => {
        sideLinks.forEach(i => {
            i.parentElement.classList.remove('active');
        })
        li.classList.add('active');
    })
});

const menuBar = document.querySelector('.content nav .bx.bx-menu');
const sideBar = document.querySelector('.sidebar');

menuBar.addEventListener('click', () => {
    sideBar.classList.toggle('close');
});

const searchBtn = document.querySelector('.content nav form .form-input button');
const searchBtnIcon = document.querySelector('.content nav form .form-input button .bx');
const searchForm = document.querySelector('.content nav form');

searchBtn.addEventListener('click', function (e) {
    if (window.innerWidth < 576) {
        e.preventDefault();
        searchForm.classList.toggle('show');
        if (searchForm.classList.contains('show')) {
            searchBtnIcon.classList.replace('bx-search', 'bx-x');
        } else {
            searchBtnIcon.classList.replace('bx-x', 'bx-search');
        }
    }
});

window.addEventListener('resize', () => {
    if (window.innerWidth < 768) {
        sideBar.classList.add('close');
    } else {
        sideBar.classList.remove('close');
    }
    if (window.innerWidth < 576 && searchForm.classList.contains('show')) {
        searchBtnIcon.classList.replace('bx-x', 'bx-search');
        searchForm.classList.remove('show');
    }
});

const themeButton = document.getElementById('theme-button')
const darkTheme = 'dark-theme'
const iconTheme = 'ri-sun-line'

if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add(darkTheme)
    themeButton.classList.add(iconTheme)
}

themeButton.addEventListener('click', () => {
    document.body.classList.toggle(darkTheme)
    themeButton.classList.toggle(iconTheme)

    if (document.body.classList.contains(darkTheme)) {
        localStorage.setItem('theme', 'dark')
    } else {
        localStorage.setItem('theme', 'light')
    }
})

document.addEventListener("DOMContentLoaded", function() {
    var dropdownToggle = document.querySelector(".profile_details_drop");
    dropdownToggle.addEventListener("click", function() {
        this.classList.toggle("open");
    });
});

function showLoader() {
    document.querySelector('.loader-container').style.display = 'block';
}

function hideLoader() {
    document.querySelector('.loader-container').style.display = 'none';
}

showLoader();

window.addEventListener('load', function() {
    hideLoader();
});
document.getElementById("printButton").addEventListener("click", function() {
    window.print();
  });

  document.addEventListener("DOMContentLoaded", function() {
    const paymentChart = document.getElementById("paymentChart").getContext("2d");
  
    // Sample data
    const paymentData = {
      labels: ["January", "February", "March", "April", "May", "June"],
      datasets: [{
        label: "Payments",
        backgroundColor: "#f6f6f9",
        borderColor: "#337ab7",
        borderWidth: 1,
        data: [1000, 1500, 1200, 1800, 2000, 2500]
      }]
    };
  
    // Create the chart
    const chart = new Chart(paymentChart, {
      type: "line",
      data: paymentData,
      options: {
        scales: {
          yAxes: [{
            ticks: {
              beginAtZero: true
            }
          }]
        }
      }
    });
  });
  