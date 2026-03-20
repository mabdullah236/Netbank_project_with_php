<?php
require_once '../db/dbconfig.php';
session_start();

if (!isset($_SESSION['isLogged']) || $_SESSION['isLogged'] != true) {
    http_response_code(403);
    header('Location: ../');
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Check if the 'id' element exists in the POST data
    try {
        // Create connection using PDO
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

        // Set the PDO error mode to exception
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Prepare SQL statement to search for the user by email
        $stmt = $conn->prepare("DELETE FROM users WHERE email = :email");

        // Bind parameters and execute the statement
        $stmt->bindParam(':email', $_SESSION['email']);
        $stmt->execute();

        // Check if any rows were affected (user deleted)
        if ($stmt->rowCount() > 0) {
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
            http_response_code(200); // User deleted successfully
        } else {
            http_response_code(404); // User not found or not deleted
        }
    } catch (PDOException $e) {
        http_response_code(404); // Unable to delete account or error deleting
        // echo "Error: " . $e->getMessage();
    }
} else {
    http_response_code(403);
}
