<?php
session_start();

if (isset($_POST['submit'])) {
  
  require 'connection.php';
  $conn = Connect();
  
  $username =  $_SESSION['login_user2'];
  $name = $conn->real_escape_string($_POST['hotels']);
  $city = $conn->real_escape_string($_POST['city']);
  $date = $conn->real_escape_string($_POST['date']);
  $members = $conn->real_escape_string($_POST['number']);

  $query = "INSERT INTO book (username,hname, city, date, members) VALUES ('$username','$name', '$city', '$date', '$members')";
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
     <link rel="stylesheet" href="css\city.css">


     
     <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
<script src="javascript\sub.js">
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
<div class="container-fluid">
</div>
<div class="container">
  <form method="post">
    <div class="table-responsive" style="padding-left: 100px; padding-right: 100px;">
      <table class="table table-striped">
        <thead class="thead-info">
          <tr>
            <th width="40%">Hotel Name</th>
            <th width="10%">City</th>
            <th width="20%">Date</th>
            <th width="20%">Total Members</th>
          </tr>
        </thead>
        <tr>
          <td>
            <select id="hotels" name="hotels">
              <option value="CTC GARDENIA RESIDENCY">CTC GARDENIA RESIDENCY</option>
              <option value="THE OCEAN PEARL">THE OCEAN PEARL</option>
              <option value="SUPRAMA RESIDENCY">SUPRAMA RESIDENCY</option>
              <option value="J.P. RESTAURANT">J.P. RESTAURANT</option>
            </select>
          </td>
          <td>
            <select id="fruits" name="city">
              <option value="Bangalore" selected>Bangalore</option>
            </select>
          </td>
          <td>
            <input type="date" name="date">
          </td>
          <td>
            <input type="number" min="1" max="6" name="number">
          </td>
        </tr>
      </table>
      <button type="submit" class="btn btn-outline-primary" name="submit" onclick="sub()">Submit Now</button>
    </div>
  </form>
</div>
</div>


</body>
</html>