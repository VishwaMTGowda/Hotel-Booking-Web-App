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
     <link rel="stylesheet" href="css\city.css">


     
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
        <a class="nav-link, navlet" href="home.php">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link, navlet" href="aboutus.php" >About Us</a>
      </li>
      <li class="nav-item">
        <a class="nav-link, navlet" href="contactus.php" tabindex="-1" >Contact Us</a>
      </li> 
      <li class="nav-item">
  <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
    <?php

    echo $count;
    ?>
  </span>
</button>
        <a class="nav-link, navlet" href="booking.php" tabindex="-1" >Bookings</a>
      </li> 
    </ul>
    <div class="navlet">
    <a href="logout.php">
 <p class="navlet" >Log Out</p>
  </a>
  </div>
</nav>
<div class="jumbotron, shadow p-3 mb-5 bg-white rounded, border-top">
     <h1>Explore India </h1>
     <p>These popular destinations have a lot to offer</p>
</div>


<div class="row g-0 bg-body-secondary position-relative,  shadow p-3 mb-5 bg-body-tertiary rounded, card1">
  <div class="col-md-6 mb-md-0 p-md-4">
    <img src="images\kerala1.webp" class="w-100" alt="...">
  </div>
  <div class="col-md-6 p-4 ps-md-0">
    <h5 class="mt-0">NIRAAMAYA RETREATS</h5>
    <p>
Kochi, Kerala.</p>

<div class="text-muted">
  <p>
Per Person

</p>
</div>
<div class="text-muted">
  <p>

₹ 10,000
</p>
<a type="button"  href="bookkerala.php" class="btn btn-outline-info">Book Now</a>
</div>
<br>
<br>
    
<nav class="navbar bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand, feature">
      <img src="images\wifi.png" alt="Logo" width="60" height="40" class="d-inline-block align-text-top">
      Free Wi-Fi
    <img src="images\ac.png" alt="Logo" width="60" height="40" class="d-inline-block align-text-top">
    Air conditioning
    </a>
    <a class="navbar-brand, feature">
      <img src="images\pool.jpg" alt="Logo" width="60" height="40" class="d-inline-block align-text-top">
      Outdoor swimming pool
    </a>
  </div>
</nav>
  </div>
</div>

<div class="row g-0 bg-body-secondary position-relative,  shadow p-3 mb-5 bg-body-tertiary rounded, card1">
  <div class="col-md-6 mb-md-0 p-md-4">
    <img src="images\kerala2.jpg" class="w-100" alt="...">
  </div>
  <div class="col-md-6 p-4 ps-md-0">
    <h5 class="mt-0">WAYANAD RESORT</h5>
    <p>
Kumarakom, Kerala.</p>

<div class="text-muted">
  <p>
Per Person
</p>
</div>
<div class="text-muted">
  <p>

₹ 10,000
</p>
<a type="button"  href="bookkerala.php" class="btn btn-outline-info">Book Now</a>
</div>
<br>
<br>
    
<nav class="navbar bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand, feature">
    <img src="images\ac.png" alt="Logo" width="60" height="40" class="d-inline-block align-text-top">
    Air conditioning
      <img src="images\pool.jpg" alt="Logo" width="60" height="40" class="d-inline-block align-text-top">
      Outdoor swimming pool
    </a>

  </div>
</nav>
  </div>
</div>

<div class="row g-0 bg-body-secondary position-relative,  shadow p-3 mb-5 bg-body-tertiary rounded, card1">
  <div class="col-md-6 mb-md-0 p-md-4">
    <img src="images\kerala3.jpg" class="w-100" alt="...">
  </div>
  <div class="col-md-6 p-4 ps-md-0">
    <h5 class="mt-0">RAMADA RESORT</h5>
    <p>
Kumbalam, Ernakulam, Kerala.</p>

<div class="text-muted">
  <p>
Per Person
</p>
</div>
<div class="text-muted">
  <p>

₹ 10,000
</p>
<a type="button"  href="bookkerala.php" class="btn btn-outline-info">Book Now</a>
</div>
<br>
<br>
    
    <nav class="navbar bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand, feature">
    <img src="images\ac.png" alt="Logo" width="60" height="40" class="d-inline-block align-text-top">
    Air conditioning
    <img src="images\pool.jpg" alt="Logo" width="60" height="40" class="d-inline-block align-text-top">
      Outdoor swimming pool
    </a>
  </div>
</nav>
  </div>
</div>

<div class="row g-0 bg-body-secondary position-relative,  shadow p-3 mb-5 bg-body-tertiary rounded, card1">
  <div class="col-md-6 mb-md-0 p-md-4">
    <img src="images\kerala4.jpg" class="w-100" alt="...">
  </div>
  <div class="col-md-6 p-4 ps-md-0">
    <h5 class="mt-0">PALMGROVE LAKE RESORT</h5>
    <p>
Punnamada, Alappuzha, Kerala.</p>

<div class="text-muted">
  <p>
Per Person
</p>
</div>
<div class="text-muted">
  <p>

₹ 10,000
</p>
<a type="button"  href="bookkerala.php" class="btn btn-outline-info">Book Now</a>
</div>
<br>
<br>
    
    <nav class="navbar bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand, feature">
      <img src="images\wifi.png" alt="Logo" width="60" height="40" class="d-inline-block align-text-top">
      Free Wi-Fi
    <img src="images\ac.png" alt="Logo" width="60" height="40" class="d-inline-block align-text-top">
    Air conditioning
    </a>
    <a class="navbar-brand, feature">
      <img src="images\pool.jpg" alt="Logo" width="60" height="40" class="d-inline-block align-text-top">
      Outdoor swimming pool
    </a>

  </div>
</nav>
  </div>
</div>

<!-- Go-top Button -->
<div id="go-top"><i class="fa fa-angle-up fa-2x"></i></div>
<div class="footer-bottom">
<div class="container">
<div class="row">
<div class="col-xs-6"> &copy; images by internet </div>
<div class="col-xs-6 text-right">
<ul>
<li><a href="">Go To Top</a></li>
</ul>
</div>
</div>
</div>
</body>

</html>