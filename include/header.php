<header class="header" data-header>
    <div class="container">
        <a href="#">
            <h1 class="logo">
                <img src="./assets/images/logo-removebg-preview.png" width="75px" height="" />
            </h1>
        </a>

        
        <button class="nav-toggle-btn" data-nav-toggle-btn aria-label="Toggle Menu">
            <ion-icon name="menu-outline" class="open"></ion-icon>
            <ion-icon name="close-outline" class="close"></ion-icon>
        </button>
        <li>
                    <a href="logout.php" class="navbar-link">Logout</a>
                </li>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const navToggleBtn = document.querySelector(".nav-toggle-btn");
                const navbar = document.querySelector(".navbar");

                navToggleBtn.addEventListener("click", function() {
                    navbar.classList.toggle("active");
                });
            });
        </script>

        <nav class="navbar">
            <ul class="navbar-list">
                 <li>
                    <a href="#">
                        <h1 class="logo">
                            <img src="./assets/images/logo-removebg-preview.png" width="75px" height="50px" />
                        </h1>
                    </a>
                </li> 
                <li>
                    <a href="index.php" class="navbar-link">Home</a>
                </li>

                <li>
                    <a href="aboutus.php" class="navbar-link">About Us</a>
                </li>

                <li>
                    <a href="tours.php" class="navbar-link">Tours</a>
                </li>

                <li>
                    <a href="#destination" class="navbar-link">Gallery</a>
                </li>

                <li>
                    <a href="#blog" class="navbar-link">Service</a>
                </li>

                <li>
                    <a href="contactus.php" class="navbar-link">Contact Us</a>
                </li>
                
            </ul>
            <?php if (strlen($_SESSION['alogin']) == 0) { ?>

                <div class="login_btn"><a href="./include/login.php" class="btn uppercase" data-toggle="modal" data-dismiss="modal">Login / Register</a></div>
            <?php } else { ?>
                <div class="dropdown">
                    <button class="dropbtn"><a href="#"><i class="fas fa-user fa" aria-hidden="true"></i></a> </button>
                    <div class="dropdown-content">
                        <a href="Profile.php">Profile Settings</a>
                        <a href="update-password.php">Reset Password</a>
                        <a href="my-booking.php">My Booking</a>
                        <a href="logout.php">Sign Out</a>
                    </div>
                <?php }; ?>


        </nav>
    </div>

</header>
<style>
    /* Style the dropdown button */
    .fa {
        color: white;
        width: 50px;
        cursor: pointer;
    }



    .header .container {
        display: flex;
        flex-wrap: nowrap;
        justify-content: space-between;
        align-items: center;
        /* height: 92px; */
        margin-top: -2rem;
    }

    /* @media (min-width: 992px) {

        .header,
        .header.active {
            height: 92px;
        }
    } */

    /* Dropdown Content (Hidden by Default) */
    .dropdown-content {
        display: none;
        position: fixed;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 5;
        margin-left: -13rem;
    }

    /* Links inside the dropdown */
    .dropdown-content a {
        color: hsl(180, 88%, 13%);
        padding: 12px 16px;
        text-decoration: none;
        display: block;
    }

    /* Change color of dropdown links on hover */
    .dropdown-content a:hover {
        background-color: #f1f1f1;
    }

    /* Show the dropdown menu on hover */
    .dropdown:hover .dropdown-content {
        display: block;
    }
</style>