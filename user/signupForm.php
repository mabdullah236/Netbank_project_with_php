<?php
session_start();

if (isset($_SESSION['isLogged'])) {
    if ($_SESSION['isLogged'] == true) {
        header('Location: ../');
    }
}

include_once("../db/dbconfig.php");
$status = 'null';

// Check if the form is submitted using POST method
if (
    $_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["name"]) &&
    isset($_POST["email"]) &&
    isset($_POST["cnic"]) &&
    isset($_POST["phoneNumber"]) &&
    isset($_POST["gender"]) &&
    isset($_POST["country"]) &&
    isset($_POST["city"]) &&
    isset($_POST["address"]) &&
    isset($_POST["password"])
) {
    // Retrieve form data
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $cnic = htmlspecialchars($_POST["cnic"]);
    $gender = htmlspecialchars($_POST["gender"]);
    $country = htmlspecialchars($_POST["country"]);
    $city = htmlspecialchars($_POST["city"]);
    $address = htmlspecialchars($_POST["address"]);
    $phoneNumber = htmlspecialchars($_POST["phoneNumber"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT); // Hash the password for security
    // $password = htmlspecialchars($_POST["password"]);

    try {
        // Use the $pdo connection from dbconfig.php
        $stmt = $pdo->prepare("INSERT INTO users (email, name, cnic, gender, country, city, address, phoneNumber, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$email, $name, $cnic, $gender, $country, $city, $address, $phoneNumber, $password]); // Use the variables you've retrieved from the form

        // Redirect to a success page or do something else
        // header("Location: success.php");
        $status = 'success';
    } catch (PDOException $e) {
        $status = 'error';
        // echo $e->getMessage();
    }
}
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
    <link rel="stylesheet" href="/stylesheets/Antena-Stylesheet.css">
    <link rel="stylesheet" href="/stylesheets/signup.css">
    <script src="/js/jquery-3.6.1.min.js"></script>
    <script src="/js/jquery.inputmask.bundle.js"></script>
    <style>
        #phone {
            position: relative;
        }

        #gender {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
            margin-left: 2px;
            margin-top: 33px;
            border: none;
            width: 404px;
            height: 45px;
            font-size: x-large;
            border-radius: 50px;
        }

        #gender:focus {
            border: none;
            outline: none;
        }

        #phone2 {
            position: relative;
            z-index: 0;
            /* Ensure the input is behind the select */
        }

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

<body style='background: white'>
    <header>
        <div id="hamburger-main"><input id="checkbox" type="checkbox"><label class="hamburger-container" for="checkbox">
                <div class="spinner top"></div>
                <div class="spinner middle"></div>
                <div class="spinner bottem"></div>
            </label></div>
        <div id="nav-container">
            <nav>
                <ul class="poppins"><!-- Logo-->
                    <li class="items">
                        <a href="/"><!-- <img src="/img/Resized-Logo.png" alt="logo">--></a>
                    </li>
                    <li class="items">
                        <a class="normalize-link" href="/">
                            <i class="fa-solid fa-house nav-icons">
                            </i>
                            <b></b>
                            <span class="text-btn">Home</span>
                        </a>
                    </li>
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
                    <li class="poppins"> <a href="loginForm.php">Login/SignUp</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <div id="container" style="margin-top: 191px;">
        <div id="form-container">
            <div id="antena-container">
                <div id="antena">
                    <i id="line"></i><i id="circle"></i><i class="signals" id="signal-1"></i><i class="signals" id="signal-2"></i><i class="signals" id="signal-3"></i>
                </div>
            </div>
            <div id="logo-container">
                <img src="/img/Resized-Logo.png" alt="">
            </div>
            <form id="form" action="./signupForm.php" method="post">
                <h3>Sign Up</h3>
                <?php if ($status == 'success') { ?>
                    <div class="alert successAlert">
                        Account Created Succesfully! Go to
                        <a href="./loginForm.php"> Login </a>
                        page.
                    </div>
                <?php } ?>
                <?php if ($status == 'error') { ?>
                    <div class="alert dangerAlert">
                        Opps! Looks Like Account Already Exist.
                    </div>
                <?php } ?>
                <div class="input-box">
                    <label class="label" for="name">Name<sup>*</sup></label>
                    <input type="text" name="name" placeholder="Enter Your Full Name" required="">
                </div>
                <div class="input-box">
                    <label class="label" for="email">Email<sup>*</sup></label>
                    <input type="email" name="email" placeholder="Enter Your Email" required="">
                </div>
                <div id="email-err">
                    <i class="valid" id="mail-err">Please Provide a valid Email Address.</i>
                </div>
                <div class="input-box">
                    <label class="label" for="cnic">CNIC<sup>*</sup></label>
                    <input id="cnic" type="text" name="cnic" placeholder="Enter your CNIC"><br>
                </div>
                <div class="input-box" id="phone">
                    <label class="label" for="phoneNumber">Phone Number<sup>*</sup></label>
                    <input id="phone2" type="tel" name="phoneNumber" placeholder="Enter Phone Number" required="">
                </div>
                <div class="input-box" id="phone">
                    <label class="label" for="gender">Gender<sup>*</sup></label>
                    <select id="gender" name="gender">
                        <!-- <option value="male"></option> -->
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                    <!-- <input id="phone2" type="tel" name="gender" placeholder="Select your Gender" required=""> -->
                </div>
                <div class="input-box">
                    <label class="label" for="country">Country<sup>*</sup></label>
                    <input type="country" name="country" placeholder="Select your City" required="">
                </div>
                <div class="input-box">
                    <label class="label" for="city">City<sup>*</sup></label>
                    <input type="city" name="city" placeholder="Enter your City" required="">
                </div>
                <div class="input-box">
                    <label class="label" for="address">Address<sup>*</sup></label>
                    <input type="text" name="address" placeholder="Enter your Address" required="">
                </div>
                <div class="input-box">
                    <label class="label" for="password">Password<sup>*</sup></label>
                    <input id="password" type="password" name="password" placeholder="Enter Password" required="">
                    <div class="eye-container">
                        <i class="fa-solid fa-eye icon open"></i><i class="fa-solid fa-eye-slash icon closed"></i>
                    </div>
                </div>
                <div id="pswd-err">
                    <i class="pswd-msg valid" id="length">Password must be of 8 characters</i>
                    <i class="pswd-msg valid" id="capital">Password must contain uppercase</i>
                    <i class="pswd-msg valid" id="letter">Password must contain lowercase </i>
                    <i class="pswd-msg valid" id="letter">Password must contain special characters(@,-,$) </i>
                    <i class="pswd-msg valid" id="number">Password must contain integer</i>
                    <span class="msg-wrong-pswd" id="final-pswd">Password is valid</span>
                </div>
                <div class="input-box">
                    <label class="label" for="username">Confirm Password<sup>*</sup></label>
                    <input type="password" name="confirmPassword" placeholder="Confirm Password" required="">
                    <div class="eye-container confirm">
                        <i class="fa-solid fa-eye icon open"></i><i class="fa-solid fa-eye-slash icon closed"></i>
                    </div>
                </div>
                <div id="confirm-err">
                    <i class="valid" id="err-confirm">Password Doesn&apos;t Match</i>
                </div>
                <div class="input-box">
                    <input id="register" type="button" value="Register">
                </div>
                <div class="links"><a id="forgot" href="loginForm.php">LOGIN</a>
                </div>
            </form>
        </div>
    </div><!-- footer-->
    <div class="main-footer-container" style="margin-top: 280px;">
        <footer class="footer-inner-container">
            <div class="waves">
                <div class="wave" id="wave1"></div>
                <div class="wave" id="wave2"></div>
                <div class="wave" id="wave3"></div>
                <div class="wave" id="wave4"></div>
            </div>
            <div class="footer-content-container">
                <div class="logo-container">
                    <div class="footer-logo">
                        <a class="footer-logo-link" href="/">
                            <img src="/img/Resized-Logo.png" alt="">
                        </a>
                    </div>
                    <div class="footer-tower">
                        <div id="signal-container">
                            <div class="signals" id="signal-1">
                            </div>
                            <div class="signals" id="signal-2">
                            </div>
                            <div class="signals" id="signal-3">
                            </div>
                        </div>
                        <img src="/img/signal-tower copy.png" alt="Singaling Tower">
                    </div>
                </div>
                <div class="footer-cards">
                    <div class="footer-content-column company">
                        <h2>Company</h2>
                        <ul>
                            <li>
                                <a href="/contact">Contact Us</a>
                            </li>
                            <li>
                                <a href="#news-container">News</a>
                            </li>
                        </ul>
                    </div>
                    <div class="footer-content-column quick-links">
                        <h2>Quick Links</h2>
                        <ul>
                            <li>
                                <a href="/apply">Apply For New Connection</a>
                            </li>
                            <li>
                                <a href="services">Services</a>
                            </li>
                            <li>
                                <a href="/Pay-Bills">Pay Bills</a>
                            </li>
                            <li>
                                <a href="/Reviews">Reviews</a>
                            </li>
                            <li>
                                <a href="#packages-container">Packages</a>
                            </li>
                        </ul>
                    </div>
                    <div class="footer-content-column contact">
                        <h2>Contact</h2>
                        <ul>
                            <li>Phone: <u>+92 300 1234567</u>
                            </li>
                            <li>E-Mail: <u>NETBANK@gmail.com</u>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div id="back-to-top">
                <a href="#"><i class="fa-solid fa-arrow-up-from-bracket"></i></a>
            </div>
            <div class="footer-copyright">
                <div class="footer-copyright-wrapper">
                    <p class="footer-copyright-text"><a class="footer-copyright-link" href="#" target="_self">&copy;2022 Copyright NETBANK | All rights
                            reserved.</a>
                    </p>
                </div>
            </div>
        </footer>
    </div>
</body>
<script src="/js/navigation.js"></script>
<script src="/js/signup.js"></script>

</html>