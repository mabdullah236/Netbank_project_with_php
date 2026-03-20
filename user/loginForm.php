<?php
require_once '../db/dbconfig.php';
session_start();

if (isset($_SESSION['isLogged'])) {
    if ($_SESSION['isLogged'] == true) {
        header('Location: ../');
    }
}

$loginStatus = "";
// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the 'id' element exists in the POST data
    if (isset($_POST['email']) && isset($_POST['pswd'])) {
        try {
            // Create connection using PDO
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

            // Set the PDO error mode to exception
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Prepare SQL statement to search for the user by email
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");

            // Bind parameters and execute the statement
            $stmt->bindParam(':email', $_POST['email']);
            $stmt->execute();

            // Fetch the record as an associative array
            $userRecord = $stmt->fetch(PDO::FETCH_ASSOC);


            if ($userRecord) {
                // If User found
                // Verify if the password matches using password_verify()
                if (password_verify($_POST['pswd'], $userRecord['password'])) {
                    // Further actions after successful authentication
                    $_SESSION['isLogged'] = true;
                    $_SESSION['email'] = $userRecord['email'];
                    $_SESSION['name'] = $userRecord['name'];
                    $_SESSION['cnic'] = $userRecord['cnic'];
                    $_SESSION['gender'] = $userRecord['gender'];
                    $_SESSION['country'] = $userRecord['country'];
                    $_SESSION['city'] = $userRecord['city'];
                    $_SESSION['address'] = $userRecord['address'];
                    $_SESSION['phoneNumber'] = $userRecord['phoneNumber'];
                    $_SESSION['password'] = $userRecord['password'];
                    header('Location: ../');
                } else {
                    $loginStatus = 'invalidPassword';
                }
            } else {
                $loginStatus = 'notFound';
            }
        } catch (PDOException $e) {
            // Handle database connection errors
            // echo "Error: " . $e->getMessage();
            $loginStatus = 'error';
        }
    } else {
        $loginStatus = 'unAuthorized';
    }
}


?>

<!DOCTYPE html>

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
    <link rel="stylesheet" href="/stylesheets/Login-Form.css">
    <link rel="stylesheet" href="/stylesheets/Antena-Stylesheet.css">
    <style>
        .alert {
            position: relative;
            padding: 0.75rem 1.25rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 0.45rem;
            padding: 10px;
            font-size: 15px;
        }

        .primaryAlert {
            color: #004085;
            background-color: #cce5ff;
            border-color: #b8daff;
        }

        /* Danger Alert */
        .dangerAlert {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        /* Success Alert */
        .successAlert {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
    </style>
</head>

<body>
    <header>
        <div id="hamburger-main">
            <input id="checkbox" type="checkbox">
            <label class="hamburger-container" for="checkbox">
                <div class="spinner top">
                </div>
                <div class="spinner middle">
                </div>
                <div class="spinner bottem">
                </div>
            </label>
        </div>
        <div id="nav-container">
            <nav>
                <ul class="poppins"><!-- Logo-->
                    <li class="items">
                        <a href="/"><!-- <img src="/img/Resized-Logo.png" alt="logo">--></a>
                    </li>
                    <li class="items">
                        <a class="normalize-link" href="/"><i class="fa-solid fa-house nav-icons"></i><b></b><span class="text-btn">Home</span></a>
                    </li>
                    <li class="items">
                        <a class="normalize-link" href="/Services"><i class="fa-solid fa-user-gear nav-icons"></i><b></b><span class="text-btn">Services</span></a>
                    </li>
                    <li class="items">
                        <a class="normalize-link" href="/Pay-Bills"><i class="fa-solid fa-file-invoice-dollar nav-icons"></i><b></b><span class="text-btn">Pay
                                Bill</span></a>
                    </li>
                    <li class="items">
                        <a class="normalize-link" href="/Apply"><i class="fa-solid fa-house-signal nav-icons"></i><b></b><span class="text-btn">Apply
                                Now</span></a>
                    </li>
                    <li class="items">
                        <a class="normalize-link" href="/Complains"><i class="fa-solid fa-hospital-user nav-icons"></i><b></b><span class="text-btn">Complains</span></a>
                    </li>
                    <li class="items">
                        <a class="normalize-link" href="/Reviews"><i class="fa-solid fa-ranking-star nav-icons"></i><b></b><span class="text-btn">Reviews</span></a>
                    </li>
                    <li class="items">
                        <a class="normalize-link" href="/Contact"><i class="fa-solid fa-blender-phone nav-icons"></i><b></b><span class="text-btn">Contacts
                                Us</span></a>
                    </li>
                </ul>
            </nav>
        </div><!-- Horizontal Nav Bar-->
        <div id="h-nav-container">
            <nav>
                <ul>
                    <li>
                        <a href="/"><img src="/img/Resized-Logo.png" alt="" style="width: 136px;"></a>
                    </li>
                    <li class="poppins"> <a href="/user/signupForm.php">Login/SignUp</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <div id="container">
        <div id="form-container" action="login.php" method="post"><!-- Antena-->
            <div id="antena-container">
                <div id="antena"><i id="line"></i><i id="circle"></i><i class="signals" id="signal-1"></i><i class="signals" id="signal-2"></i><i class="signals" id="signal-3"></i></div>
            </div>
            <div id="logo-container"><a href="/"><img src="/img/Resized-Logo.png" alt=""></a></div>
            <div id="avatar-container"><img src="/img/avatar.png" alt="User"></div><!-- Login Form-->
            <form id="form" action="loginForm.php" method="post">
                <h3>Log in</h3>
                <?php if ($loginStatus == 'invalidPassword' || $loginStatus == 'notFound') { ?>
                    <div class="alert dangerAlert">
                        Invalid Credentials!
                    </div>
                <?php } ?>
                <?php if ($loginStatus == 'error' || $loginStatus == 'unAuthorized') { ?>
                    <div class="alert dangerAlert">
                        Opps! Something went wrong.
                    </div>
                <?php } ?>
                <div class="input-box"><ion-icon class="icon" name="person-outline"></ion-icon><input type="text" name="email" placeholder="Enter Your email" required=""></div>
                <div class="input-box"><ion-icon class="icon" name="lock-closed-outline"></ion-icon><input id="password" type="password" name="pswd" placeholder="Enter Your Password" required="">
                    <div class="eye-container"><ion-icon class="icon open" name="eye-outline"></ion-icon><ion-icon class="icon closed" name="eye-off-outline"></ion-icon></div>
                </div>
                <div class="input-box"><input type="submit" value="Log in"></div>
                <div class="links"><a id="forgot" href="signupForm.php">Create Account?</a><a id="forgot" href="#">Forgot Password?</a></div>
            </form>
        </div>
    </div><!-- footer-->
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
                            <li>Phone: <u>+92 300 1234567</u></li>
                            <li>E-Mail: <u>NETBANK@gmail.com</u></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div id="back-to-top"><a href="#"><i class="fa-solid fa-arrow-up-from-bracket"></i></a></div>
            <div class="footer-copyright">
                <div class="footer-copyright-wrapper">
                    <p class="footer-copyright-text"><a class="footer-copyright-link" href="#" target="_self">&copy;2022
                            Copyright NETBANK | All rights
                            reserved.</a></p>
                </div>
            </div>
        </footer>
    </div>
</body>
<script src="/js/navigation.js"></script>
<script src="/js/login.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>