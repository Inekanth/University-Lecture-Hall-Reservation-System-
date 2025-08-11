

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta type="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ULHR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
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
  <li class="nav-item">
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
 
</ul>
  </nav>
<div  class="badge bg-primary text-wrap" style="width: 100%;" >
  <h4>LECTURER DETAILS
    <div class="spinner-grow" role="status">
  <span class="visually-hidden">Loading...</span>
    </div>
    </h4>
</div>

     <br>
     <br>
            
     <div class="px-4 mx-4">
            
            <?php
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "ulhr";

                $conn = new mysqli ($servername, $username, $password, $dbname);

                if ($conn->connect_error) {
                  die ("Connection failed:"* $conn->connect_error);
                }

                $sql = "SELECT FullName, MobileNumber, Email FROM lecturer";
                $result = $conn->query($sql);

                if ($result->num_rows > 0){
                  echo "<table class='table'> <tr> <th scope='col'> LECTURER NAME </th> <th scope='col'> MOBILE NUMBER</th> <th scope='col'> EMAIL</th> </tr>";

                  while($row = $result->fetch_assoc()) {
                    echo "<tr> <td>" . $row ["FullName"] . "</td> <td>" . $row ["MobileNumber"] . "</td> <td>" .
                    $row ["Email"] . "</td>  </tr>";

                  }
                  echo "</table>";

                } 
                  else {
                    echo "0 results";
                  }
                $conn->close();   
            ?>
     </div>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2" crossorigin="anonymous"></script>
  </body>

</html>