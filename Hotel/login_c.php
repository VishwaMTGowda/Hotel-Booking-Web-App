<?php
// session_start();
$error='';

if (isset($_POST['submit'])) {
     if (empty($_POST['email']) || empty($_POST['password'])) {
         $error = "Email or password is invalid";
     } else {
         $email = $_POST['email'];
         $password = $_POST['password'];
 
         require 'connection.php';
         $conn = Connect();
 
         // Prepare the query with placeholders
         $query = "SELECT email, password FROM customer WHERE email=? AND password=? LIMIT 1";
 
         // Prepare and bind the parameters
         $stmt = $conn->prepare($query);
         $stmt->bind_param("ss", $email, $password);
         $stmt->execute();
 
         // Bind the result variables
         $stmt->bind_result($resultEmail, $resultPassword);
 
         // Fetch the results
         if ($stmt->fetch()) {
             $_SESSION['login_user2'] = $resultEmail; // Initializing Session
             header("location: home.php"); // Redirecting To Other Page
             exit;
         } else {
             $error = "Email or password is invalid";
         }
 
         // Close the statement and connection
         $stmt->close();
         $conn->close();
     }
 }
 
?>