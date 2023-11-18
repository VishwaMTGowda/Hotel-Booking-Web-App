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

<div class="bd-example">
  <div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
      <li data-target="#carouselExampleCaptions" data-slide-to="0" class="active"></li>
      <li data-target="#carouselExampleCaptions" data-slide-to="1"></li>
      <li data-target="#carouselExampleCaptions" data-slide-to="2"></li>
      <li data-target="#carouselExampleCaptions" data-slide-to="3"></li>
    </ol>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="images\slide3.jpg" class="d-block w-100" style="width:100px; height:350px;">
        <div class="carousel-caption d-none d-md-block">
          <h5>ST REGIS RESIDENCYl</h5>
          <p>Hotel in South Mumbai, Mumbai..</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="images\slide2.jpg" class="d-block w-100" alt="..." style="width:100px; height:350px;">
        <div class="carousel-caption d-none d-md-block">
          <h5>NIRAAMAYA RETREATS</h5>
          <p>Kochi, Kerala.</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="images\slide1.jpg" class="d-block w-100" alt="..." style="width:100px; height:350px;">
        <div class="carousel-caption d-none d-md-block">
          <h5>RAMADA RESORT</h5>
          <p>Kumbalam, Ernakulam, Kerala.</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="images\slide4.jpg" class="d-block w-100" alt="..." style="width:100px; height:350px;">
        <div class="carousel-caption d-none d-md-block">
          <h5>PEBBLES</h5>
          <p>T-Nagar, Chennai.</p>
        </div>
      </div>
    </div>
    <a class="carousel-control-prev" href="#carouselExampleCaptions" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carouselExampleCaptions" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>
</div>

<div class="jumbotron, shadow p-3 mb-5 bg-white rounded, border-top">
     <h1>Explore India </h1>
     <p>These popular destinations have a lot to offer</p>
</div>
<div class="containet">
<div class="card, city, shadow-lg p-3 mb-5 bg-white rounded, border" style="width: 40%;">
  <img src="images\delhi.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text, cityname">Delhi</p>
    <a type="button"  href="delhi.php" class="btn btn-outline-success">Click here</a>
  </div>
</div>
<div class="card, city, shadow-lg p-3 mb-5 bg-white rounded, border" style="width:40%;">
  <img src="images\bang.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text, cityname">Bengaluru</p>
    <a type="button"  href="bang.php" class="btn btn-outline-success">Click here</a>
  </div>
</div>
<div class="card, city, shadow-lg p-3 mb-5 bg-white rounded, border" style="width: 40%;">
  <img src="images\chennai.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text, cityname">Chennai</p>
    <a type="button"  href="chennai.php" class="btn btn-outline-success">Click here</a>
  </div>
</div>
</div>
<div class="containet">
<div class="card, city, shadow-lg p-3 mb-5 bg-white rounded, border" style="width: 40%;">
  <img src="images\mumbai.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text, cityname">Mumbai</p>
    <a type="button"  href="mumbai.php" class="btn btn-outline-success">Click here</a>
  </div>
</div>
<div class="card, city, shadow-lg p-3 mb-5 bg-white rounded, border" style="width:40%;">
  <img src="images\kerala.webp" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text, cityname">Kerala</p>
    <a type="button"  href="kerala.php" class="btn btn-outline-success">Click here</a>
  </div>
</div>
<div class="card, city, shadow-lg p-3 mb-5 bg-white rounded, border" style="width: 40%;">
  <img src="images\mysuru.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text, cityname">Mysuru</p>
    <a type="button"  href="mysuru.php" class="btn btn-outline-success">Click here</a>
  </div>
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
