<?php
session_start();

if (isset($_POST['submit'])) {
    require 'connection.php';
    $conn = Connect();

    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);
    $city = $conn->real_escape_string($_POST['city']);
    $zip = $conn->real_escape_string($_POST['zip']);

    $query = "INSERT into customer(username, email, password, city, zip) VALUES ('$username', '$email', '$password', '$city', '$zip')";
    $success = $conn->query($query);

    if (!$success) {
        die("Couldn't enter data: " . $conn->error);
    }

    $conn->close();
}

// if (empty($_POST["email"])) {
//   $emailErr = "";
//  } else {
//   $email = test_input($_POST["email"]);
//   // check if e-mail address is well-formed
//   if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
//   $emailErr = "Invalid email format";
//   }
//  }
 

?>


<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
     <link rel="stylesheet" href="css\forget.css">
     <script>
  function actcreated() {
     alert("Your account has been created!");
}
     </script>
     <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </script>
     <title>Hotel Book</title>
</head>
<body>
  
<nav class="navbar navbar-expand-lg navbar-light bg-primary">
  <a class="navbar-brand, navlet" href="#">Book Hotel</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link, navlet" href="index1.php">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link, navlet" href="aboutus.php" tabindex="-1" >About Us</a>
      </li>
      <li class="nav-item">
        <a class="nav-link, navlet" href="contactus.php" tabindex="-1" >Contact Us</a>
      </li>
    </ul>
  </div>
</nav>

<div class="container, form">
<form method="post" name="myform">
     <div class="signform">
     <div class="form-group">
    <label for="inputcity">Username</label>
    <input type="text" class="form-control" id="Username" placeholder="Enter Username" name="username" required >
  </div>

  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="inputEmail4">Email</label>
      <input type="email" class="form-control" id="inputEmail4" placeholder="Email" name="email" required>
    </div>
    <div class="form-group col-md-6">
      <label for="inputPassword4">Password</label>
      <input type="password" class="form-control" id="inputPassword4" placeholder=" Enter Password" name="password" required>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="inputCity">City</label>
      <input type="text" class="form-control" id="inputCity" required placeholder="Enter Your City" name="city">
    </div>
    <div class="form-group col-md-2">
      <label for="inputZip">Zip</label>
      <input type="tel" class="form-control" id="inputZip" required maxlength="6" placeholder="Enter Your Zip Code" name="zip">
    </div>
  </div>
  <div class="form-group">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" id="gridCheck">
      <label class="form-check-label" for="gridCheck" required>
        Check me out
      </label>
    </div>
  </div>

  
  <input type="submit"  name="submit" type="button" id="submit" onclick="actcreated()" class="btn btn-primary pull-right"/>
  <a type="link"  href="index1.php" class="btn btn-success">Log in</a>
</form>
</div>
</div>