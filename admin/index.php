<?php
session_start();
error_reporting(0);
include('includes/db.php');

if(isset($_POST['login']))
  {
    $adminuser=$_POST['username'];
    $password=$_POST['password'];
    $query=mysqli_query($con,"select id from tbladmin where  UserName='$adminuser' && Password='$password' ");
    $ret=mysqli_fetch_array($query);
    if($ret>0){
      $_SESSION['fosaid']=$ret['id'];
     header('location:dashboard.php');
    }
    else{
    $msg="Invalid Details.";
    }
  }
  ?>
<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href= "foodimages/main-logo-ny2.png">
    <title>Safari| Admin Login</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet">

    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

</head>

<body class="gray-bg">

    <div class="loginColumns animated fadeInDown">
        <div class="row">

            <div class="col-md-6">
                <h2 class="font-bold"><span style="color:gold;font-size:30px;">Safari</span><span style="color:firebrick;font-size:30px;"> Grill</span> System manager|<span style="color:cadetblue;font-size:30px;">
                 Admin Login</span></h2>

              
            </div>
            <div class="col-md-6">
                <div class="ibox-content">
                     <p style="font-size:16px; color:red" align="center"> <?php if($msg){
    echo $msg;
  }  ?> </p>
                    <form class="m-t" role="form" action="" method="post" name="login">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="username" name="username" required="">
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" placeholder="Password" required="" name="password">
                        </div>
                        <button style="color: yellow; background: #117964; transition: background 0.3s ease-in-out;" 
                onmouseover="this.style.background='rgb(30, 27, 27)'" onmouseout="this.style.background='#117964'"  type="submit" class="btn btn-primary block full-width m-b" name="login">Login</button>

                        <a href="forgot-password.php">
                            <p>Forgot password?</p>
                        </a>

                        
                       
                    </form>
                    
                </div>
            </div>
        </div>
        <hr/>
       
    </div>
<?php include_once('includes/footer.php');?>
</body>

</html>
