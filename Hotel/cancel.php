<?php

require 'connection.php';
$conn = Connect();

if (isset($_GET['cancel'])) {
    $name = $_GET['cancel'];
    $sql = "DELETE FROM `book` WHERE hname = '$name'";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo "Your booking has been canceled";
    } else {
        echo "Not deleted";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Document</title>
</head>
<body>
     <div class="container">
          <p> <a href="home.php">Click here to go Home page </a></p>
          
     </div>
     
</body>
</html>
