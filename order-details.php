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
                        <h1 itemprop="headline">Order #<?php echo $_GET['onumber']; ?> Details</h1>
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
                                        $query = mysqli_query($con, "select * from  orders  where  orderno='$oid'");
                                        $count = 1;
                                        while ($row = mysqli_fetch_array($query)) {
                                        ?>
                                            <h3 align="center">Order #<?php echo $oid; ?> Details</h3>
                                            <table border="1" style="padding-left:10%">
                                                <tr>
                                                    <th>Order Number#</th>
                                                    <td><?php echo $row['orderno']; ?></td>
                                                    <th>Order Date/Time</th>
                                                    <td><?php echo $row['ordertimestamp'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Order Status</th>
                                                    <td colspan="3">
                                                        <?php
                                                        $status = $row['orderstatus'];
                                                        if ($status == '') {
                                                            echo "Waiting for Restaurant confirmation";
                                                        } else {
                                                            echo $status;
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Ordered Products:</th>
                                                    <td><?php echo $row['products'] ?></td>
                                                    <th>Price:</th>
                                                    <td><?php echo $row['amount_paid'] ?> Kr</td>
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
