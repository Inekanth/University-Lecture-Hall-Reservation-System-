<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if(isset($_POST['login']))
  {
    $emailcon=$_POST['emailcont'];
    $password=md5($_POST['password']);
    $query=mysqli_query($con,"select lecid from lecturer where  (Email='$emailcon' || MobileNumber='$emailcon') && Password='$password' ");
    $ret=mysqli_fetch_array($query);
    if($ret>0){
      $_SESSION['uid']=$ret['lecid'];
     echo "<script type='text/javascript'> document.location ='lecturerdashboard.php'; </script>";
    }
    else{
    echo "<script>alert('Invalid Details');</script>";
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
   
<div  class="badge bg-primary text-wrap" style="width: 100%;" >
  <h4>SIGN IN YOUR ACCOUNT
    <div class="spinner-grow" role="status">
  <span class="visually-hidden">Loading...</span>
    </div>
    </h4>
</div>

<br><br>

<div class="px-4 mx-4">            
                          
<form method="POST">
                    

                    <div class="row mb-3">
                      <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
                      <div class="col-sm-10">
                      <input type="text" class="form-control" placeholder="Registered Email" required="true" name="emailcont">
                      </div>
                    </div>
                    <div class="row mb-3">
                      <label for="inputPassword3" class="col-sm-2 col-form-label">Password</label>
                      <div class="col-sm-10">
                      <input type="password" class="form-control" placeholder="Password" name="password" required="true">
                      </div>
                    </div>
                  
                    
                    
                    </fieldset>
                    <div style="display:flex; justify-content:flex-end; width:50%; padding:0;">
                    <button class="btn btn-primary" type="submit" name="login" >Sign IN</button>
                    </div>
                                              <br>
                   
                                        
                  </form>
</div>
     

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2" crossorigin="anonymous"></script>
</body>
</html>

