<?php

session_start();

require 'connection.php';
$conn = Connect();

$query = "SELECT COUNT(*) AS count FROM book";
$result = $conn->query($query);

if ($result) {
    $row = $result->fetch_assoc();
    $count = $row['count'];
    // echo "Total count: " . $count;
} else {
    echo "Error executing the query: " . $conn->error;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
     <link rel="stylesheet" href="css\home.css">


     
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
        <a class="nav-link, navlet" href="index1.php">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link, navlet" href="aboutus.php" >About Us</a>
      </li>
      <li class="nav-item">
        <a class="nav-link, navlet" href="contactus.php" tabindex="-1" >Contact Us</a>
      </li> 
    </ul>
    <div class="navlet">
    <a href="logout.php">
 <p class="navlet" >Log Out</p>
  </a>
  </div>
</nav>
<br>
<div class="container">
     <div class="jumbotron">
     <h1 style="color:blue;"> About Us </h1>
Welcome to our hotel booking platform! With our advanced technology, we connect customers with our wide range of hotel partners, catering to all their needs. On our platform, you can easily search and discover hotels that suit your preferences. We value customer feedback, so you can also read and write reviews shared by fellow customers. Additionally, you'll be able to view photos of the hotels to get a better understanding of the facilities and ambiance.

Once you find the perfect hotel, you can proceed to make a booking right from our platform. We have secure payment options available for your convenience.
     <p>Launched in 2023, 
</p>
<h1></h1>
<h2 style="color:blue;">Start exploring and booking today!
</h2>
    </div>
</div>
<div class="container">
  <div class="jumbotron">
  <h4>Address</h4>
      <address>
      <strong>  SDM Degree College,</strong>
    <br>
      Ujire,<br>
      D.K, Karnataka,India<br />
      <abbr title="Phone">P:</abbr> <a href="www.google.com/search=+91 9088448697">+91 9088448697</a><br>
      <abbr title="Phone">P:</abbr> <a href="+91 861879910">+91 861879910</a><br />
      <abbr title="Email">E:</abbr> <a href="#">vishwamtgowda@gamil.com</a><br>
      <abbr title="Email">E:</abbr> <a href="#">bharathkotyan.com</a><br>
      </address>
  </div>
</div>
<div class="container">
     <div class="jumbotron">
<center>
          <h5>Follow us on  </h5>
          <a href="https://www.instagram.com/">
          <img src="images\insta.jpg"  class="icon" style="height:40px; width:40px;">
          </a>
          <a  href="https://www.facebook.com/">
          <img src="images\facebook.jpg" class="icon" style="height:40px; width:40px;">
        
     </a>
     <a href="https://twitter.com/login">
          <img src="images\twitter.png" class="icon" style="height:40px; width:40px;">
</a>
<a href="https://www.youtube.com/">
          <img src="images\ytube.png" class="icon" style="height:40px; width:40px;">
</a>

</center>
     </div>
</div>

<div class="col-md-3 col-sm-3, footer">
   
    </div>
  </div>
</div>
<div class="footer-bottom">
<div class="container">
<div class="row">
<div class="col-xs-6"> &copy; 2017 Pearl All Rights Reserved </div>
<div class="col-xs-6 text-right">
<ul>
<li><a href="">Go To Top</a></li>
</ul>
</div>
</div>
</div>
</div>
</footer>
</body>
</html>