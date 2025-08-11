<?php
session_start();
include('includes/dbconnection.php');
if (isset($_POST['submit'])) {
    $hallname = $_POST['hallname'];
    $starttime = $_POST['starttime'];
    $endtime = $_POST['endtime'];
    $date = $_POST['date'];
    $course = $_POST['course'];
    $lecture_id = $_SESSION['uid'];
    $ret = mysqli_query($con, "select lecid from reservation where lecid='$lecture_id' && starttime='$starttime' && date='$date'");
    $result = mysqli_fetch_array($ret);
    if ($result > 0) {
        echo "<script>alert('This hall already reserved by another lecturer in same time');</script>";
    } else {
        $query = mysqli_query($con, "insert into reservation(hallname, starttime,endtime, date,  course, lecid) value('$hallname', '$starttime', '$endtime', '$date', '$course', '$lecture_id' )");
        if ($query) {
            echo "<script>alert('You have successfully reserved');</script>";
        } else {
            echo "<script>alert('Something Went Wrong. Please try again');</script>";
            echo "<script>window.location.href ='reservation.php'</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>



    <title>ULHR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">  
</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<ul class="nav nav-pills">

<li class="nav-item">
    <a class="nav-link active" aria-current="page" href="lecturerdashboard.php"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-door-fill" viewBox="0 0 16 16">
  <path d="M6.5 14.5v-3.505c0-.245.25-.495.5-.495h2c.25 0 .5.25.5.5v3.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5z"/>
</svg></a>
  </li>
  
  <li class="nav-item">
    <a class="nav-link" href="lecturersignup1.php">ADD LECTURER</a>
  </li>


  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">RESERVATIONS </a>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="reservation.php">MAKE RESERVATION  </a></li>
      <li><a class="dropdown-item" href="dltreservation.php">VIEW & REMOVE </a></li>
       </ul>
  </li>


 
</ul>`
</nav>
  
               
<div  class="badge bg-primary text-wrap" style="width: 100%;" >
  <h4>LECTUREHALL RESERVATION
    <div class="spinner-grow" role="status">
  <span class="visually-hidden">Loading...</span>
    </div>
    </h4>
</div>
<br><br>
 
<div class="px-4 mx-4">

                    <form class="row g-3" method="POST">

                    <div class="col-12">

                        <label for="hall" class="form-label">Hall name:</label>
                        <?php
                        $query = "SELECT hallname FROM lecturehall";
                        $result = $con->query($query);
                        if ($result->num_rows > 0) {
                            $options = mysqli_fetch_all($result, MYSQLI_ASSOC);
                        }
                        ?>
                        <select class="form-select" name="hallname">
                            <option>Select lecturehall</option>
                            <?php
                            foreach ($options as $option) {
                            ?>
                                <option><?php echo $option['hallname']; ?> </option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                        <br>
                        <div class="col-md-6">
                        <label for="starttime" class="form-label">Start Time:</label>
                        <input type="time" class="form-control" id="starttime" name="starttime" min="06:00" max="18:00" required>
                        </div>
                        <br>
                        <div class="col-md-6">
                        <label for="endtime" class="form-label">End Time:</label>
                        <input type="time" class="form-control" id="endtime" name="endtime" min="06:00" max="18:00" required>
                        </div>
                        <br>

                        <div class="col-12">
                        <label for="date" class="form-label">Date:</label>
                        <input type="date" class="form-control" id="date" name="date">
                        </div>
                        <br>

                        <div class="col-12">
                        <label class="form-label" for="course">Course:</label>
                        <select class="form-select" name="course" id="course">
                        <option selected>Select a course</option>    
                        <option value="ANS">ANS</option>
                            <option value="AQT">AQT</option>
                            <option value="EAG">EAG</option>
                            <option value="PLT">PLT</option>
                            <option value="TEA">TEA</option>
                            <option value="ENM">ENM</option>
                            <option value="HTE">HTE</option>
                            <option value="HRD">HRD</option>
                            <option value="CST">CST</option>
                            <option value="IIT">IIT</option>
                            <option value="MRT">MRT</option>
                            <option value="SCT">SCT</option>
                            <option value="BBST">BBST</option>
                            <option value="BET">BET</option>
                            <option value="ICT">ICT</option>

                        </select>
                        </div>


                        <div style="display:flex; justify-content:flex-end; width:50%; padding:0;">
                        
                            <button class="btn btn-primary" type="submit" name="submit">Reserve</button>
                        </div>
                        

                    </form>
                    </div>
  

                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2" crossorigin="anonymous"></script>
</body>

</html>
