<?php
session_start();
error_reporting(0);
include('includes/db.php');
if (strlen($_SESSION['fosaid']==0)) {
   header('location:logout.php');
  } else{

if(isset($_POST['submit']))
  {
    
    $oid=$_GET['bookingid'];
    $ressta=$_POST['status'];
   // Automatic remark based on status
   switch ($ressta) {
    case 'Reservation is Confirmed by Restaurant Admin':
        $remark = 'Reservation is Confirmed by Restaurant Admin';
        break;
    case 'Booking Cancelled':
        $remark = 'Your bookin has been Cancelled either because it was requiered of you /restaurant';
        break;
        case 'Visited':
          $remark = 'Thank you for visiting us! We hope you had a great time and we look forward to seeing you again soon! &#128522;';

          break;
      
    default:
        $remark = $_POST['restremark']; // Custom remark or a fallback
        break;
}


 $toemail=$_POST['useremail'];
    
    
   $query=mysqli_query($con, "update  tbooking set bookingStatus='$ressta' where bookingNo='$oid'");
    if ($query) {
//Code for email
$subj=" Booking Update";       
$heade .= "MIME-Version: 1.0"."\r\n";
$heade .= 'Content-type: text/html; charset=iso-8859-1'."\r\n";
$heade .= 'From:SafariGrillRestaurant<noreply@safari-africanfood.free.nf>'."\r\n";    
$msgec.="<html></body><div><div>Hello,</div></br></br>";
$msgec.="<div style='padding-top:8px;'> Your booking has been updated <br />
<strong> Booking Number: </strong> $oid </br>
<strong> Booking status: </strong> $ressta </br>
<strong> Remark: </strong> $remark </br>
</div><div></div></body></html>";
mail($toemail,$subj,$msgec,$heade);
    $msg="Booking Has been updated";
  }
  else
    {
      $msg="Something Went Wrong. Please try again";
    }

  
}
  

  ?>
<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href= "foodimages/main-logo-ny2.png">
    <title>Safari System manager</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="css/plugins/iCheck/custom.css" rel="stylesheet">
    <link href="css/plugins/steps/jquery.steps.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

</head>

<body>

    <div id="wrapper">

    <?php include_once('includes/leftbar.php');?>

        <div id="page-wrapper" class="gray-bg">
             <?php include_once('includes/header.php');?>
        <div class="row border-bottom">
        
        </div>
            <div class="row wrapper border-bottom white-bg page-heading">
            <div class="col-lg-10">
                <h2>Booking Details #<?php echo $_GET['bookingid'];?></h2>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="dashboard.php">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a>Booking Detail</a>
                    </li>
                    <li class="breadcrumb-item active">
                        <strong>Update</strong>
                    </li>
                </ol>
            </div>
        </div>
        <div class="wrapper wrapper-content animated fadeInRight">
            
            <div class="row">
                <div class="col-lg-12">
                    <div class="ibox">
                        
                        <div class="ibox-content">
                           <?php
 $oid=$_GET['bookingid'];
$ret=mysqli_query($con,"select * from tbooking where tbooking.bookingNo='$oid'");
$cnt=1;
while ($row=mysqli_fetch_array($ret)) {

?>
<div class="row">
  <div class="col-6">
     <p style="font-size:16px; color:red; text-align: center"><?php if($msg){
    echo $msg;
  }  ?> </p>
<table border="1" class="table table-bordered mg-b-0">
 <tr align="center">
<td colspan="2" style="font-size:20px;color:blue">
 Booking Details</td></tr>

    <tr>
    <th>Booking Number</th>
    <td><?php  echo $row['bookingNo'];?></td>
  </tr>
  <tr>
    <th>Booking Date </th>
    <td><?php  echo $row['bookingDate'];?></td>
  </tr>
  
  <tr>
    <th>Booking Time</th>
    <td><?php  echo $uemail=$row['bookingTime'];?></td>
  </tr>
  <tr>
    <th>Number Of Persons</th>
    <td><?php  echo $row['noPerson'];?></td>
  </tr>
  <tr>
    <th>Requirments</th>
    <td><?php  echo $row['message'];?></td>
    </tr>
    <tr>
    <th>posting Date and Time</th>
    <td><?php  echo $row['postingDate'];?></td>
    </tr>
    <tr>
    
  
    <tr>
    <th>bookingStatus</th>
    <td> <?php  
    $bookingstatus=$row['bookingStatus'];
if($row['bookingStatus']=="Booking has been successfully placed")
{
  echo "Booking has been successfully placed";
}
if($row['bookingStatus']=="Reservation is Confirmed by Restaurant Admin")
{
  echo "Reservation is Confirmed by Restaurant Admin";
}


if($row['bookingStatus']=="Visited")
{
  echo "Visited";
}
if($row['bookingStatus']=="")
{
  echo "Wait for restaurants approval";
}
if($row['bookingStatus']=="Booking Cancelled")
{
  echo "Booking Cancelled";
}


     ;?></td>
  </tr>
</table>
</div>
<div class="col-6" style="margin-top:2%">
  <?php  
$query=mysqli_query($con,"select * from tbooking where tbooking.bookingNo='$oid'");
$num=mysqli_num_rows($query);
$cnt=1;?>
<table border="1" class="table table-bordered mg-b-0">
 <tr align="center">
<td colspan="6" style="font-size:20px;color:blue">
 User Details</td></tr> 

 <tr>
    <th>#</th>
<th>Booking No. </th>
<th>Name</th>
<th>Email</th>
<th>Mobile Number</th>

</tr>
<?php  
while ($row1=mysqli_fetch_array($query)) {
  ?>
<tr>
  <td><?php echo $cnt;?></td>
 <td><?php echo $row1['bookingNo']?></td> 
  <td><?php  echo $row1['fullName'];?></td> 
    <td><?php  echo $uemail=$row1['emailId'];?></td> 
   <td><?php  echo $row1['phoneNumber'];?></td> 
   

      
</tr>
<?php 
} ?>



</table>  


</div>


     </div>   
                            
    


                            <table class="table mb-0">

<?php

  if($bookingstatus=="Booking has been successfully placed"  || $bookingstatus=="Reservation is Confirmed by Restaurant Admin"|| $bookingstatus==""){ ?>


<form name="submit" method="post"> 
<tr>
    <th></th>
    <td>
      <input type="hidden" name="useremail" value="<?php echo $uemail;?>">
    
  </tr>

  <tr>
    <th>Restaurant Status :</th>
    <td>
   <select name="status" class="form-control wd-450" required="true" >
     <option value="Reservation is Confirmed by Restaurant Admin" selected="true">Reservation is Confirmed by Restaurant Admin</option>
          <option value="Booking Cancelled">Reservation Cancelled</option>
     
     
     <option value="Visited">Visited</option>
   </select></td>
  </tr>
    <tr align="center">
    <td colspan="2"><button type="submit" name="submit" class="btn btn-primary">Update Reservation </button></td>
  </tr>
</form>
  <?php } ?>
 


</table>

<?php } ?>



                        </div>
                    </div>
                    </div>

                </div>
            </div>
        <?php include_once('includes/footer.php');?>

        </div>
        </div>



    <!-- Mainly scripts -->
    <script src="js/jquery-3.1.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="js/plugins/slimscroll/jquery.slimscroll.min.js"></script>

    <!-- Custom and plugin javascript -->
    <script src="js/inspinia.js"></script>
    <script src="js/plugins/pace/pace.min.js"></script>

    <!-- Steps -->
    <script src="js/plugins/steps/jquery.steps.min.js"></script>

    <!-- Jquery Validate -->
    <script src="js/plugins/validate/jquery.validate.min.js"></script>


    <script>
        $(document).ready(function(){
            $("#wizard").steps();
            $("#form").steps({
                bodyTag: "fieldset",
                onStepChanging: function (event, currentIndex, newIndex)
                {
                    // Always allow going backward even if the current step contains invalid fields!
                    if (currentIndex > newIndex)
                    {
                        return true;
                    }

                    // Forbid suppressing "Warning" step if the user is to young
                    if (newIndex === 3 && Number($("#age").val()) < 18)
                    {
                        return false;
                    }

                    var form = $(this);

                    // Clean up if user went backward before
                    if (currentIndex < newIndex)
                    {
                        // To remove error styles
                        $(".body:eq(" + newIndex + ") label.error", form).remove();
                        $(".body:eq(" + newIndex + ") .error", form).removeClass("error");
                    }

                    // Disable validation on fields that are disabled or hidden.
                    form.validate().settings.ignore = ":disabled,:hidden";

                    // Start validation; Prevent going forward if false
                    return form.valid();
                },
                onStepChanged: function (event, currentIndex, priorIndex)
                {
                    // Suppress (skip) "Warning" step if the user is old enough.
                    if (currentIndex === 2 && Number($("#age").val()) >= 18)
                    {
                        $(this).steps("next");
                    }

                    // Suppress (skip) "Warning" step if the user is old enough and wants to the previous step.
                    if (currentIndex === 2 && priorIndex === 3)
                    {
                        $(this).steps("previous");
                    }
                },
                onFinishing: function (event, currentIndex)
                {
                    var form = $(this);

                    // Disable validation on fields that are disabled.
                    // At this point it's recommended to do an overall check (mean ignoring only disabled fields)
                    form.validate().settings.ignore = ":disabled";

                    // Start validation; Prevent form submission if false
                    return form.valid();
                },
                onFinished: function (event, currentIndex)
                {
                    var form = $(this);

                    // Submit form input
                    form.submit();
                }
            }).validate({
                        errorPlacement: function (error, element)
                        {
                            element.before(error);
                        },
                        rules: {
                            confirm: {
                                equalTo: "#password"
                            }
                        }
                    });
       });
    </script>

</body>

</html>
   <?php } ?>