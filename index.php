<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation Menu</title>
    <link rel="stylesheet" href="/stylesheets/nav-bar.css">
    <link rel="stylesheet" href="/stylesheets/footer.css">
    <link rel="stylesheet" href="/stylesheets/hamburger-style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,600;1,400&amp;family=Roboto&amp;family=Ubuntu&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="/stylesheets/home-page.css">

    <?php if (isset($_SESSION['isLogged']) && $_SESSION['isLogged'] == true) { ?>
        <link rel="stylesheet" href="/stylesheets/drop-down-profile.css">
    <?php } ?>
</head>

<body>
    <header>
        <div id="hamburger-main"><input id="checkbox" type="checkbox"><label class="hamburger-container" for="checkbox">
                <div class="spinner top"></div>
                <div class="spinner middle"></div>
                <div class="spinner bottem"></div>
            </label></div>
        <div id="nav-container">
            <nav>
                <ul class="poppins"><!-- Logo-->
                    <li class="items"><a href="/"><!-- <img src="/img/Resized-Logo.png" alt="logo">--></a></li>
                    <li class="items"><a class="normalize-link" href="/"><i class="fa-solid fa-house nav-icons"></i><b></b><span class="text-btn">Home</span></a></li>
                    <li class="items"><a class="normalize-link" href="/Services"><i class="fa-solid fa-user-gear nav-icons"></i><b></b><span class="text-btn">Services</span></a></li>
                    <li class="items"><a class="normalize-link" href="/Pay-Bills"><i class="fa-solid fa-file-invoice-dollar nav-icons"></i><b></b><span class="text-btn">Pay Bill</span></a></li>
                    <li class="items"><a class="normalize-link" href="/Apply"><i class="fa-solid fa-house-signal nav-icons"></i><b></b><span class="text-btn">Apply Now</span></a></li>
                    <li class="items"><a class="normalize-link" href="/Complains"><i class="fa-solid fa-hospital-user nav-icons"></i><b></b><span class="text-btn">Complains</span></a></li>
                    <li class="items"><a class="normalize-link" href="/Reviews"><i class="fa-solid fa-ranking-star nav-icons"></i><b></b><span class="text-btn">Reviews</span></a></li>
                    <li class="items"><a class="normalize-link" href="/Contact"><i class="fa-solid fa-blender-phone nav-icons"></i><b></b><span class="text-btn">Contacts Us</span></a></li>
                </ul>
            </nav>
        </div><!-- Horizontal Nav Bar-->
        <div id="h-nav-container">
            <nav>
                <ul>
                    <li><a href="/"><img src="/img/Resized-Logo.png" alt="" style="width: 136px;"></a></li>
                    <?php if (isset($_SESSION['isLogged']) && $_SESSION['isLogged'] == true) { ?>
                        <li class="poppins" id='loginButton'>
                            <!-- Drop Down Menu Work--><img class="user-pic" src="/img/avatar.png" onclick="toggleMenu()" />
                            <div class="sub-menu-wrap" id="subMenu">
                                <div class="sub-menu">
                                    <div class="user-info"><img src="/img/avatar.png" />
                                        <h3><?php echo $_SESSION['name']; ?></h3>
                                    </div>
                                    <hr />
                                    <a class="sub-menu-link" href="/user/">
                                        <img src="/img/profile.png" />
                                        <p class=".drop-down-para">Profile</p><span>&gt;</span>
                                    </a>
                                    <a class="sub-menu-link" href="#" onclick="confirmDelete()">
                                        <img src="/img/help.png" />
                                        <p class=".drop-down-para"> Delete Account</p><span>&gt;</span>
                                    </a>
                                    <!-- <a class="sub-menu-link" href="#">
                                        <img src="/img/help.png" />
                                        <p class=".drop-down-para">Help &amp; Support</p><span>&gt;</span>
                                    </a> -->
                                    <a class="sub-menu-link" href="/user/logout.php"><img src="/img/logout.png" />
                                        <p class=".drop-down-para">Logout</p><span>&gt;</span>
                                    </a>
                                </div>
                            </div>
                        </li>
                    <?php } else { ?>
                        <li class="poppins">
                            <a href="/user/signupForm.php">Login/SignUp</a>
                        </li>
                    <?php } ?>
                </ul>
            </nav>
        </div>
    </header><!-- Body Content-->
    <section id="body-container"><!-- Slideshow container-->
        <div class="slideshow-container"><i class="fa-solid fa-circle-left prev-btn"></i>
            <div class="slider">
                <div class="slide active"><img src="/img/coverage_.jpg" alt="">
                    <div class="info">
                        <h2 class="poppins">High Coverage Areas</h2>
                        <p class="seoge">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                            incididunt ut
                            labore
                            et dolore magna aliqua.</p>
                    </div>
                </div>
                <div class="slide"><img src="/img/call.jpg" alt="">
                    <div class="info">
                        <h2 class="poppins">High Calling Quality</h2>
                        <p class="seoge">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                            incididunt ut
                            labore
                            et dolore magna aliqua.</p>
                    </div>
                </div>
                <div class="slide"><img src="/img/liveStreaming.jpg" alt="">
                    <div class="info">
                        <h2 class="poppins">4K Live Streaming</h2>
                        <p class="seoge">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                            incididunt ut
                            labore
                            et dolore magna aliqua.</p>
                    </div>
                </div>
                <div class="slide"><img src="/img/fiber2.jpg" alt="">
                    <div class="info">
                        <h2 class="poppins">Fiber Connection</h2>
                        <p class="seoge">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                            incididunt ut
                            labore
                            et dolore magna aliqua.</p>
                    </div>
                </div>
                <div class="slide"><img src="/img/hands-1666433204872-7518.jpg" alt="">
                    <div class="info">
                        <h2 class="poppins">One CLick Resoponse</h2>
                        <p class="seoge">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                            incididunt ut
                            labore
                            et dolore magna aliqua.</p>
                    </div>
                </div>
                <div class="navigation"></div>
                <div class="navigation-visibility">
                    <div class="slide-icon active"></div>
                    <div class="slide-icon"></div>
                    <div class="slide-icon"></div>
                    <div class="slide-icon"></div>
                    <div class="slide-icon"></div>
                </div>
            </div><i class="fa-solid fa-circle-right next-btn"></i>
            <div class="tv-stand"></div>
            <div class="tv-pad"></div>
        </div><!-- Packages Cards--><!-- <h1>Packages</h1>-->
        <div class="cards-container">
            <div class="card">
                <div class="icon"><i class="fa-solid fa-globe"></i></div>
                <div class="content">
                    <h2>Connection Speed: 4 Mbps</h2>
                    <h2>Monthly Fee: Rs.1200/- </h2><a href="/Apply">Get it Now</a>
                </div>
            </div>
            <div class="card">
                <div class="icon"><i class="fa-solid fa-gem"></i></div>
                <div class="content">
                    <h2>Connection Speed: 8 Mbps</h2>
                    <h2>Monthly Fee: Rs.1800/- </h2><a href="/Apply">Get it Now</a>
                </div>
            </div>
            <div class="card">
                <div class="icon"><i class="fa-solid fa-rocket"></i></div>
                <div class="content">
                    <h2>Connection Speed: 16 Mbps</h2>
                    <h2>Monthly Fee: Rs.2400/- </h2><a href="/Apply">Card Three</a>
                </div>
            </div>
        </div>
    </section><!-- footer-->
    <div class="main-footer-container">
        <footer class="footer-inner-container">
            <div class="waves">
                <div class="wave" id="wave1"></div>
                <div class="wave" id="wave2"></div>
                <div class="wave" id="wave3"></div>
                <div class="wave" id="wave4"></div>
            </div>
            <div class="footer-content-container">
                <div class="logo-container">
                    <div class="footer-logo"><a class="footer-logo-link" href="/"><img src="/img/Resized-Logo.png" alt=""></a></div>
                    <div class="footer-tower">
                        <div id="signal-container">
                            <div class="signals" id="signal-1"></div>
                            <div class="signals" id="signal-2"></div>
                            <div class="signals" id="signal-3"></div>
                        </div><img src="/img/signal-tower copy.png" alt="Singaling Tower">
                    </div>
                </div>
                <div class="footer-cards">
                    <div class="footer-content-column company">
                        <h2>Company</h2>
                        <ul>
                            <li><a href="/contact">Contact Us</a></li>
                            <li><a href="#news-container">News</a></li>
                        </ul>
                    </div>
                    <div class="footer-content-column quick-links">
                        <h2>Quick Links</h2>
                        <ul>
                            <li><a href="/apply">Apply For New Connection</a></li>
                            <li><a href="services">Services</a></li>
                            <li><a href="/Pay-Bills">Pay Bills</a></li>
                            <li><a href="/Reviews">Reviews</a></li>
                            <li><a href="#packages-container">Packages</a></li>
                        </ul>
                    </div>
                    <div class="footer-content-column contact">
                        <h2>Contact</h2>
                        <ul>
                            <li>Phone: <u>+92 300 114417236</u></li>
                            <li>E-Mail: <u>NETBANK@gmail.com</u></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div id="back-to-top"><a href="#"><i class="fa-solid fa-arrow-up-from-bracket"></i></a></div>
            <div class="footer-copyright">
                <div class="footer-copyright-wrapper">
                    <p class="footer-copyright-text"><a class="footer-copyright-link" href="#" target="_self">&copy;2022 Copyright NETBANK | All rights
                            reserved.</a></p>
                    <p><b>Created by M.Abdullah</b></p>
                </div>
            </div>
        </footer>
    </div>
</body>
<script>
    function confirmDelete() {
        // Use the confirm method to show a dialog with "OK" and "Cancel" buttons
        var userConfirmation = confirm('Are you sure to delete it?');

        // Check the user's choice
        if (userConfirmation) {
            const url = '/user/delete.php';

            // Fetch GET request with JSON data
            fetch(url, {
                    method: 'get',
                })
                .then(response => response.text())
                .then(data => {
                    // Handle response data
                    // Check if any rows were affected (user deleted)
                    alert("Account Deleted Successfully!");
                    location.reload();
                })
                .catch(error => {
                    alert("Oop! Something went wrong!");
                    window.location.href = "/user/logout.php";
                });
        }
    }
</script>
<script src="/js/navigation.js"></script>
<script src="/js/home-slider.js"></script>

</html>