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

     <!-- <script>
function displayDay() {
    var inputDate = document.getElementById("dateInput").value;
    var date = new Date(inputDate);
    var day = date.toLocaleDateString("en-US", { weekday: 'long' });

    document.getElementById("dayOutput").textContent = day;
}
</script> -->
    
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
<div class="container-lg-">

<table class="table">
  <thead>
    <tr>
      <th scope="col">Hotel Name</th>
      <th scope="col">City</th>
      <th scope="col">Date</th>
      <th scope="col">Total Members</th>
      <th scope="col">Total Price</th>
      <th scope="col">Operation</th>
      <th scope="col">Payment</th>
    </tr>
  </thead>
  <?php
$sql = "SELECT * FROM `book`";
$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $name = $row['hname'];
        $city = $row['city'];
        $date = $row['date'];
        $members = $row['members'];
        $price = $members * 10000;

        echo '

        <th scope="row">' . $name . '</th>
        <td>' . $city . '</td>
        <td><input type="date" id="dateInput" onchange="displayDay()" value="' . $date . '"></td>
        <td>' . $members . '</td>
        <td>' . '₹' . $price . '</td>
        <td><button class="btn btn-danger"><a href="cancel.php?cancel=' . $name . '">Cancel</a></button></td>
        <td><button class="btn btn-success"><a href="payment.php">Pay Now</a></button></td>
        </tr>';
    }
  }
  ?>

  </tbody>
</table>

</div>

