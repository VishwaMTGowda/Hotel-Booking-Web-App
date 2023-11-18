<?php
session_start();

if (isset($_POST['submitt'])) {
  
  require 'connection.php';
  $conn = Connect();
  
  $email = $conn->real_escape_string($_POST['email']);
  $query = "INSERT INTO forget (email) VALUES ('$email')";
  $success = $conn->query($query);

  if (!$success) {
    die("Couldn't enter data: " . $conn->error);
  }

  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
     <link rel="stylesheet" href="css\forget.css">
     <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
<script src="javascript\forget.js">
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
        <a class="nav-link, navlet" href="#">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link, navlet" href="#" style="color:white;">About Us</a>
      </li>
      <li class="nav-item">
        <a class="nav-link, navlet" href="#" tabindex="-1" >Contact Us</a>
      </li>
    </ul>
  </div>
</nav>

<div class="container">
  <div class="pass">
<form method="post">
<label for="input" class="form-label"><h3>Reset your password</h3></label>
<input type="email" id="email" class="form-control" aria-labelledby="passwordHelpBlock" placeholder="Enter E-Mail Address"  name="email" required>
<div id="passwordHelpBlock" class="form-text">If the account exists, we'll email you instructions to reset the password.
</div>
<br>
<div class="#">
<input type="submit"  type="button" id="submit" name="submitt" onclick="succes()" class="btn btn-primary pull-right"/>    
</div>
</form>
</div>
</div>
        
</body>
</html>


