<!DOCTYPE html>
<html>

<head>
  <title> ULHR
  </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
  <style>
body {
  background-image: url('images/bg.jpg');
  background-repeat: no-repeat;
  background-attachment: fixed; 
  background-size: 100% 100%;
}
</style>
</head>
 
<body>
  




<nav class="navbar navbar-dark bg-dark">



<ul class="nav nav-pills">

<nav class="navbar navbar-dark bg-dark">
  <a class="navbar-brand" href="#">
    <img src="images/logo.png" width="30" height="30" alt="">
  </a>
</nav>
&nbsp;


<li class="nav-item">
    <a class="nav-link active" aria-current="page" href="index.php">HOME</a>
  </li>
    <a class="nav-link" href="lecturerdetails.php">LECTURER</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="lechall.php">LECTURE HALL</a>
  </li>
  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">MORE&#128274; </a>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="signin.php">ADMIN &#128736;</a></li>
      <li><a class="dropdown-item" href="lecturersigninpage.php">LECTURER&#128187;</a></li>
     
  
    </ul>
  </li>
 
</ul>`
</nav>


<div  class="badge bg-primary text-wrap" style="width: 100%;" >
  <h4>WELCOME TO... UWU LECTURE HALL MANAGEMENT SYSTEM !!
    <div class="spinner-grow" role="status">
  <span class="visually-hidden">Loading...</span>
    </div>
    </h4>
</div>
<br>
<br>




  <?php
  include('includes/dbconnection.php');
  ?>

  <form method="post"  style="padding:20px;background-color:Gainsboro">
    <select name="filter" >
      <option value="All"></option>
      <option value="Today">Today's reservation</option>
      <option value="old">old reservation</option>
      <option value="upcoming">upcoming reservation</option>
    </select>
    <input type="submit" name="Submit" value="Filter">
  
  </form>
  
  <div class="mx-auto" style="width: 200px;">
  <?php
  if (isset($_POST['filter'])) {
    $filter = $_POST['filter'];
  } else {
    $filter = "All";
  }
  echo "
<h4 >
$filter  reservations
</h4> ";

  if ($filter == "Today") {
    $sql = "SELECT lecturer.FullName,hallname, starttime, endtime, date,course FROM reservation
INNER JOIN lecturer ON reservation.lecid = lecturer.lecid where date(date)=curdate() ";
  } elseif ($filter == "upcoming") {

    $sql = "SELECT lecturer.FullName,hallname, starttime, endtime, date,course FROM reservation
INNER JOIN lecturer ON reservation.lecid = lecturer.lecid where date(date)>curdate() ";
  } elseif ($filter == "old") {

    $sql = "SELECT lecturer.FullName,hallname, starttime, endtime, date,course FROM reservation
    INNER JOIN lecturer ON reservation.lecid = lecturer.lecid where date(date)<curdate() ";
  } else {

    $sql = "SELECT lecturer.FullName,hallname, starttime, endtime, date,course FROM reservation
INNER JOIN lecturer ON reservation.lecid = lecturer.lecid  ";
  }
?>
  </div>



  
 
<div class="px-4 mx-4">


<?php



  if ($result = mysqli_query($con, $sql)) {
    if (mysqli_num_rows($result) > 0) {
      echo "<table class='table table-dark table-hover' >";
      echo "<tr>";
      echo "<th scope='col'>LECTURER</th>";
      echo "<th scope='col'>HALL NAME</th>";
      echo "<th scope='col'>START TIME</th>";
      echo "<th scope='col'>END TIME</th>";
      echo "<th scope='col'>DATE</th>";
      echo "<th scope='col'>COURSE</th>";
      echo "</tr>";
      while ($row = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>" . $row["FullName"] . "</td>";
        echo "<td>" . $row['hallname'] . "</td>";
        echo "<td>" . $row['starttime'] . "</td>";
        echo "<td>" . $row['endtime'] . "</td>";
        echo "<td>" . $row['date'] . "</td>";
        echo "<td>" . $row['course'] . "</td>";
        echo "</tr>";
      }
      echo "</table>";
      // Close result set
      mysqli_free_result($result);
    } else {
      echo "No reservation.";
    }
  } else {
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
  }

  // Close connection
  mysqli_close($con);
  ?>

</div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2" crossorigin="anonymous"></script>
 
</body>

</html>