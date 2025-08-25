<?php
session_start();
error_reporting(0);
include('includes/db.php');
if (strlen($_SESSION['fosaid']==0)) {
   header('location:logout.php');
  } else{

    if(isset($_POST['submit'])) {
      $oid=$_GET['orderid'];
      $ressta=$_POST['status'];
      
      // Automatic remark based on status
      switch ($ressta) {
          case 'Order has been sent to the kitchen':
              $remark = 'Your order now is in the kitchen Queue';
              break;
          case 'order Cancelled':
              $remark = 'Your order has been Cancelled either because it was requiered of you /restaurant';
              break;
          case 'Food being Prepared':
              $remark = 'Almost done your food is being Prepared';
              break;
          case 'Food is ready for Pickup':
            $remark = 'Your food is ready for Pickup &#128522;';
              break;
          case 'The Food is already Delivered':
            $remark = 'We wish you to enjoy your food &#128522;';
              break;
          default:
              $remark = $_POST['restremark']; // Custom remark or a fallback
              break;
      }
  
      $toemail=$_POST['useremail'];
      
    
    
   $query=mysqli_query($con, "update  orders set orderstatus='$ressta' where orderno='$oid'");
    if ($query) {
//Code for email
$subj=" Order Update";       
$heade .= "MIME-Version: 1.0"."\r\n";
$heade .= 'Content-type: text/html; charset=iso-8859-1'."\r\n";
$heade .= 'From:SafariGrillRestaurant<noreplay@safari-africanfood.free.nf>'."\r\n";    
$msgec.="<html></body><div><div>Hello,</div></br></br>";
$msgec.="<div style='padding-top:8px;'> Your order has been updated <br />
<strong> Order Number: </strong> $oid </br>
<strong> Order status: </strong> $ressta </br>
<strong> Remark: </strong> $remark </br>
</div><div></div></body></html>";
mail($toemail,$subj,$msgec,$heade);
    $msg="Order Has been updated";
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
                <h2>Order Details #<?php echo $_GET['orderid'];?></h2>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="dashboard.php">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a>Order Detail</a>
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
 $oid=$_GET['orderid'];
$ret=mysqli_query($con,"select * from orders where orders.orderno='$oid'");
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
 Order Details</td></tr>

    <tr>
    <th>Order Number</th>
    <td><?php  echo $row['orderno'];?></td>
  </tr>
  <tr>
    <th>Products</th>
    <td><?php  echo $row['products'];?></td>
  </tr>
  <tr>
    <th>Order Date</th>
    <td><?php  echo $row['ordertimestamp'];?></td>
  </tr>
  <tr>
    <th>Price</th>
    <td><?php  echo $row['amount_paid'];?> Kr</td>
  </tr>
  <tr>
    <th>Payment mode</th>
    <td><?php  echo $row['pmode'];?></td>
  </tr>
 
  <tr>
    <th>Order Status</th>
    <td> <?php  
    $orserstatus=$row['orderstatus'];
if($row['orderstatus']=="Order has been successfully placed")
{
  echo "Order has been successfully placed";
}
if($row['orderstatus']=="Order has been sent to the kitchen")
{
  echo "Order is in the kitchen Queue";
}

if($row['orderstatus']=="Food being Prepared")
{
  echo "Food being Prepared";
}
if($row['orderstatus']=="Food is ready for Pickup")
{
  echo "Food is ready for Pickup";
}
if($row['orderstatus']=="The Food is already Delivered")
{
  echo "The Food is already Delivered";
}
if($row['orderstatus']=="")
{
  echo "Wait for restaurants approval";
}
if($row['orderstatus']=="order Cancelled")
{
  echo "order Cancelled";
}


     ;?></td>
  </tr>
</table>
     </div>
<div class="col-6" style="margin-top:2%">
  <?php  
$query=mysqli_query($con,"select * from orders where orders.orderno='$oid'");
$num=mysqli_num_rows($query);
$cnt=1;?>
<table border="1" class="table table-bordered mg-b-0">
 <tr align="center">
<td colspan="6" style="font-size:20px;color:blue">
 User Details</td></tr> 

 <tr>
    <th>#</th>
<th>Order Number</th>
<th>Name</th>
<th>E-Mail</th>
<th>Phone</th>

</tr>
<?php  
while ($row1=mysqli_fetch_array($query)) {
  ?>
<tr>
  <td><?php echo $cnt;?></td>
 <td><?php echo $row1['orderno']?></td> 
  <td><?php  echo $row1['name'];?></td> 
    <td><?php  echo  $uemail=$row1['email'];?></td> 
   <td><?php  echo $row1['phone'];?></td> 
      
</tr>
<?php 
} ?>


</table>  


</div>


     </div>   
                            



                            <table class="table mb-0">

<?php

  if($orserstatus=="Order has been successfully placed" ||$orserstatus=="Order has been sent to the kitchen" || $orserstatus=="Food being Prepared" || $orserstatus=="Food is ready for Pickup" || $orserstatus=="" ){ ?>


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
     <option value="Order has been sent to the kitchen" selected="true">Order has been sent to the kitchen</option>
     <option value="Food being Prepared">Food being Prepared</option>
     <option value="Food is ready for Pickup">Food is ready for Pickup</option>
     <option value="The Food is already Delivered">Food Delivered</option>
     <option value="order Cancelled">Order Cancelled</option>
   </select></td>
  </tr>
    <tr align="center">
    <td colspan="2"><button type="submit" name="submit" class="btn btn-primary">Update order</button></td>
  </tr>
</form>
  <?php } ?>
 


</table>

<?php } ?>



<?php  }  
?>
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
