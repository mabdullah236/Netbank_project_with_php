<?php
session_start();
unset($_SESSION['isLogged']);
unset($_SESSION['email']);
unset($_SESSION['name']);
unset($_SESSION['cnic']);
unset($_SESSION['gender']);
unset($_SESSION['country']);
unset($_SESSION['city']);
unset($_SESSION['address']);
unset($_SESSION['phoneNumber']);
unset($_SESSION['password']);
header('Location: loginForm.php');
