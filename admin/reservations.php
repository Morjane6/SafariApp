<?php
session_start();
require "includes/functions.php";
require "includes/db.php";
if(!isset($_SESSION['fosaid'])) {
    header("location: logout.php");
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
    <script>
        function check() {
            return confirm("Are you sure you want to delete this record?");
        }
    </script>
</head>

<body>
    <div id="wrapper">
        <?php include_once('includes/leftbar.php'); ?>
        <div id="page-wrapper" class="gray-bg">
            <?php include_once('includes/header.php'); ?>
            <div class="wrapper wrapper-content animated fadeInRight">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="ibox">
                            <div class="ibox-content">
                                <table class="table table-bordered mg-b-0">
                                    <p style="text-align: center; color: blue; font-size: 25px">All Reservations</p>
                                </table>
                                <?php
                                $result = "";
                                $per_page = 20;
                                $count = $con->query("SELECT * FROM tbooking");
                                $pages = ceil((mysqli_num_rows($count)) / $per_page);
                                if(isset($_GET['page'])) {
                                    $page = $_GET['page'];
                                } else {
                                    $page = 1;
                                }
                                $start = ($page - 1) * $per_page;
                                $reserve = $con->query("SELECT * FROM tbooking LIMIT $start, $per_page");
                                if($reserve->num_rows) {
                                    $result = "<table class='table table-hover'>
                                    <thead>
                                    <th>S/N</th>
                                    <th>Booking No.</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Booking Status</th>
                                    <th>Action</th>
                                    </thead>
                                    <tbody>";
                                    $x = 1;
                                    while($row = $reserve->fetch_assoc()) {
                                        $reserve_id = $row['bookingNo'];
                                        $date_res = $row['bookingDate'];
                                        $time = $row['bookingTime'];
                                        $suggestions = $row['bookingStatus'];
                                        $result .=  "<tr>
                                            <td>$x</td>
                                            <td>$reserve_id</td>
                                            <td>$date_res</td>
                                            <td>$time</td>
                                            <td>$suggestions</td>
                                            <td><a href='viewreservation.php?bookingid=$reserve_id'>View Details</a></td>
                                            <td><a href='reservations.php?delete=$reserve_id' onclick='return check();'><i class='pe-7s-close-circle'></i>Delete</a></td>
                                        </tr>";
                                    
                                    
                                        $x++;
                                    }
                                    $result .= "</tbody>
                                    </table>";
                                } else {
                                    $result = "<p style='color:red; padding: 10px; background: #ffeeee;'>No Table reservations available yet</p>";
                                }
                                if(isset($_GET['delete'])) {
                                    $delete = preg_replace("#[^0-9]#", "", $_GET['delete']);
                                    if($delete != "") {
                                        $sql = $con->query("DELETE FROM tbooking WHERE bookingNo='".$delete."'");
                                        if($sql) {
                                            echo "<script>alert('Successfully deleted')</script>";
                                        } else {
                                            echo "<script>alert('Operation Unsuccessful. Please try again')</script>";
                                        }
                                    }
                                }
                                echo $result;
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
