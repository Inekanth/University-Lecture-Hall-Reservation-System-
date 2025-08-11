<?php
include_once("includes/dbconnection.php");
if(isset($_POST['submit']))
{
	$name=$_POST['name'];
	$contactno=$_POST['contactno'];
	
	$query=mysqli_query($con,"insert into lecturehall(hallname,noofseats) values('$name','$contactno')");
	if($query)
	{
	echo "<script>alert('Data inserted successfully');</script>";
	}
	else
	{
		echo "<script>alert('Data not inserted');</script>";
	}
}
 ?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta http-equiv="content-type" content="text/html; charset=UTF-8">
		<meta charset="utf-8">
		<title>ULHR</title>
		<meta name="generator" content="Bootply" />
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
	</head>
	<body>

  <nav class="navbar navbar-dark bg-dark">

<ul class="nav nav-pills">

<li class="nav-item">
    <a class="nav-link active" aria-current="page" href="dashboard.php"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-door-fill" viewBox="0 0 16 16">
  <path d="M6.5 14.5v-3.505c0-.245.25-.495.5-.495h2c.25 0 .5.25.5.5v3.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5z"/>
</svg></a>
  </li>

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">ADMIN PROFILE </a>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="adminsigup.php">ADD ADMIN </a></li>
      <li><a class="dropdown-item" href="dltadmin.php">VIEW & REMOVE </a></li>
       </ul>
  </li>


  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">LECTURER PROFILE </a>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="lecturersignup.php">ADD LECTURER </a></li>
      <li><a class="dropdown-item" href="dltlecturer.php">VIEW & REMOVE </a></li>
       </ul>
  </li>


  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">LECTURE HALL </a>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="addhall.php">ADD HALL </a></li>
       </ul>
  </li>
 
</ul>`
</nav>
	

<div  class="badge bg-primary text-wrap" style="width: 100%;" >
  <h4>ADD LECTUREHALL
    <div class="spinner-grow" role="status">
  <span class="visually-hidden">Loading...</span>
    </div>
    </h4>
</div>


<div class="px-4 mx-4">

		<form name="insert" action="" method="post">
     <table width="100%"  border="0">
    <tr>
    <th height="62" scope="row">Hall name </th>
    <td width="71%"><input type="text" name="name" id="name" value=""  class="form-control" required /></td>
  </tr>  
 
  <tr>
    <th height="62" scope="row">No of seats</th>
    <td width="71%"><input type="text" name="contactno" id="contactno" value=""  class="form-control" maxlength="10" required /></td>
  </tr>
  
  
    <th height="62" scope="row"></th>
    
    <td width="71%"><input type="submit" name="submit" value="ADD" class="btn btn-primary" /> </td>
    
</tr>
</table>
 </form>
</div>

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2" crossorigin="anonymous"></script>
	</body>
</html>