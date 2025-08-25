<?php

include('db.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <link rel="shortcut icon" href= "img/main-logo-ny2.png">
    <title>Safari|Grill Resturant</title>
    <link rel="stylesheet" href="assets/css/icons.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/red-color.css">
    <link rel="stylesheet" href="assets/css/yellow-color.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>

<body itemscope>

    <section>
        <div class="block">
            <div class="fixed-bg" style="background-image: url(assets/images/topbg.jpg);"></div>
            <div class="page-title-wrapper text-center">
                <div class="col-md-12 col-sm-12 col-lg-12">
                    <div class="page-title-inner">
                        <h1 itemprop="headline">Booking #<?php echo $_GET['onumber']; ?> Details</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="bread-crumbs-wrapper">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="safariHome.php" title="" itemprop="url">Home</a></li>
                
            </ol>
        </div>
    </div>

    <section>
        <div class="block gray-bg bottom-padd210 top-padd30">

            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="sec-box">
                            <div class="sec-wrapper">

                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="booking-table">
                                        <?php

                                        $oid = $_GET['onumber'];
                                        $query = mysqli_query($con, "select * from  tbooking where  bookingNo='$oid'");
                                        $count = 1;
                                        while ($row = mysqli_fetch_array($query)) {
                                        ?>
                                            <h3 align="center">Booking #<?php echo $oid; ?> Details</h3>
                                            <table border="1" style="padding-left:10%">
                                                <tr>
                                                    <th>Booking Number#</th>
                                                    <td><?php echo $row['bookingNo']; ?></td>
                                                    <th>Booking Date</th>
                                                    <td><?php echo $row['bookingDate'] ?></td>
                                                </tr>
                                                <th>Booking Time</th>
                                                    <td><?php echo $row['bookingTime'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Booking Status</th>
                                                    <td colspan="3">
                                                        <?php
                                                        $status = $row['bookingStatus'];
                                                        if ($status == '') {
                                                            echo "Waiting for Restaurant confirmation";
                                                        } else {
                                                            echo $status;
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Persons :</th>
                                                    <td><?php echo $row['noPerson'] ?></td>
                                                    <th>Requermets:</th>
                                                    <td><?php echo $row['message'] ?></td>
                                                </tr>
                                            </table>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>


</body>

</html>
