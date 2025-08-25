<div  class="row border-bottom">
    <nav  style="background-color:black;color:red;" class="navbar navbar-static-top " role="navigation" style="margin-bottom: 0">
    <div class="navbar-header"  style="background-color:black;">
       
       
    </div>
    <p style="font-size: 20px;padding-top:1%" ><a href="#"><img src="foodimages/main-logo.png" style="width: 100px; height: 30px;"></a></p>
    
        <ul  class="nav navbar-top-links navbar-right"  style="background-color:black;">
            <?php
            $queryOrders = "SELECT * FROM orders WHERE orderstatus = 'Order has been successfully placed'";
            $retOrders = mysqli_query($con, $queryOrders);
            $numOrders = mysqli_num_rows($retOrders);

            $queryBookings = "SELECT * FROM tbooking WHERE bookingStatus = 'Booking has been successfully placed'";
            $retBookings = mysqli_query($con, $queryBookings);
            $numBookings = mysqli_num_rows($retBookings);
            ?>   
            
            <li class="dropdown">
                <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                    <i style="color:yellow;" class="fa fa-bell"></i> <span style="background-color:red;" class="label label-primary"><?php echo $numOrders + $numBookings; ?></span>
                </a>

                <ul style="width:400px;" class="dropdown-menu dropdown-alerts">
                    <?php if($numOrders > 0): ?>
                        <?php while($order = mysqli_fetch_array($retOrders)): ?>
                            <li>
                                <a class="dropdown-item" href="viewfoodorder.php?orderid=<?php echo $order['orderno']; ?>">
                                    <i class="fa fa-envelope fa-fw"></i> #<?php echo $order['orderno']; ?> Order Received from <?php echo $order['name']; ?>
                                </a>
                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>

                    <?php if($numBookings > 0): ?>
                        <?php while($booking = mysqli_fetch_array($retBookings)): ?>
                            <li>
                                <a class="dropdown-item" href="viewreservation.php?bookingid=<?php echo $booking['bookingNo']; ?>">
                                    <i class="fa fa-envelope fa-fw"></i> #<?php echo $booking['bookingNo']; ?> Booking Received from <?php echo $booking['fullName']; ?>
                                </a>
                            </li>
                        <?php endwhile; ?>
                    <?php endif; ?>

                    <?php if($numOrders == 0 && $numBookings == 0): ?>
                        <li><a class="dropdown-item" href="#">No New Orders or Bookings Received</a></li>
                    <?php endif; ?>
                </ul>
            </li>

            <li>
                <a href="logout.php">
                    <i style="color:yellow;"class="fa fa-sign-out"></i><span style="color:yellow;"> Log out</span>
                </a>
            </li>
            
        </ul>

    </nav>
</div>
