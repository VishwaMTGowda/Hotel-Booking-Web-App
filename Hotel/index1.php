<?php
session_start();
include('login_c.php');

if(isset($_SESSION['login_user2'])){
    header("Location: home.php");
    exit;
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
     <style>
          body {
     background-image: url("images/background.jpg");
     background-repeat: no-repeat;
     background-size: cover;
     background-attachment: fixed;
   }

          </style>
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
     <link rel="stylesheet" href="css\index1.css">
     <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
     <title>Hotel Book</title>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-primary">
  <a class="navbar-brand, navlet" href="index1.php" >Book Hotel</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
     
      <li class="nav-item">
        <a class="nav-link, navlet" href="aboutus.php" tabindex="-1" active>About Us</a>
      </li>
      <li class="nav-item">
        <a class="nav-link, navlet" href="contactus.php" tabindex="-1" >Contact Us</a>
      </li>
    </ul>
    <div class="sign">
    <p>need an account? </p>
  </div>
  
  </div>
  <div class="navlet">
    <a href="signup.php">
 <p class="navlet">Sign Up</p>
  </a>
    </div>
</nav>

  <div class="container, lang">
    <h1 class="display-4">Welcome To Book Hotel</h1>
    <p class="lead">Your kind of holiday, Your kind of Place.</p>
  </div>
</div>

<form class="login" method="POST" action="">
<span class="let"> <?php echo $error;?>
  </span>

  <div class="form-group, formid">
  <h5> Log in to continue</h5><br>
    <label for="exampleInputEmail1">Email address</label>
    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email" placeholder="Enter email" required>
  </div>
  
  <div class="form-group, formid">
    <label for="exampleInputPassword1">Password</label>
    <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" name="password" maxlength="4" required>
  </div>
  <div class="form-group form-check">
    <label class="form-check-label" for="exampleCheck1" ><a href="forget.php" style="color:yellow;"> Forgot Password</a></label>
  </div>
  <button type="submit" class="btn btn-primary" id="submit" name="submit">Submit</button>
</form>
    

</body>
</html>