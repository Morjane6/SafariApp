    <nav class="navbar-default navbar-static-side" role="navigation"style="background-color:black;" >
        <div class="sidebar-collapse">
            <ul class="nav metismenu" id="side-menu">
                <li class="nav-header" style="background:black;">
                    <div class="dropdown profile-element">
                        <img alt="image" class="rounded-circle" src="foodimages/download.png"  style="width: 50px; height: 30px;"/>
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <?php
$admid=$_SESSION['fosaid'];
$ret=mysqli_query($con,"select AdminName from tbladmin where id='$admid'");
$row=mysqli_fetch_array($ret);
$name=$row['AdminName'];

?>
                        
                        <span style="color:red;" class="text-muted text-xs block"><?php echo $name; ?> <b style="color:red;" class="caret"></b></span>


                        </a>
                        <ul  class="dropdown-menu animated fadeInRight m-t-xs">
                            <li><a class="dropdown-item" href="adminprofile.php">Profile</a></li>
                            <li><a class="dropdown-item" href="changepassword.php">Change Password</a></li>
                            <li class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </div>
                    <div class="logo-element" >
                        IN+
                    </div>
                </li>
                <li>
                    <a href="dashboard.php"><i class="fa fa-th-large" style="color:red;"></i> <span style="color:yellow;"  class="nav-label">Dashboards</span> <spans   class="fa arrow"></span></a>
                                    </li>
                                    <li>
                    <a href="user-detail.php"><i class="fa fa-users"style="color:red;"></i> <span class="nav-label" style="color:yellow;">Reg Users</span> <span class="fa arrow"></span></a>
                                    </li>
                
              
               
              
                <li>
                    <a href="#"><i class="fa fa-edit" style="color:red;"></i> <span class="nav-label" style="color:yellow;">Food Category</span><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li><a href="add-foodcategory.php">Add Food Category</a></li>
                        <li><a href="manage-foodcategory.php">Manage Food Category</a></li>
                    
                       
                    </ul>
                </li>
 <li>
                    <a href="#"><i class="fa fa-edit"style="color:red;"></i> <span class="nav-label" style="color:yellow;">Food Menu</span><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li><a href="add-fooditem.php">Add Food</a></li>
                        <li><a href="manage-fooditems.php">Manage Food</a></li>
                    
                       
                    </ul>
                </li>  
                <li>
                    <a href="#"><i class="fa fa-list" style="color:red;"></i> <span class="nav-label" style="color:yellow;">Orders</span><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                    <li><a href="notconfirmedyet.php">Successfully placed</a></li>
                        <li><a href="confirmed-order.php">In kitchen Qeue</a></li>
                        <li><a href="foodbeingprepared.php">Being prepared</a></li>
                        <li><a href="food-pickup.php">Ready for Pickup</a></li>
                        <li><a href="food-delivered.php">Already Delivered</a></li>
                        <li><a href="canclled-order.php">Cancelled</a></li>
                         <li><a href="all-order.php">All Orders</a></li>
                    
                       
                    </ul>
                </li>
                <li>
                <a href="#"><i class="fa fa-list" style="color:red;"></i> <span class="nav-label" style="color:yellow;">Reservations</span><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                    <li><a href="newreservation.php">Successfully placed</a></li>
                    <li><a href="confirmed-booking.php">Confirmed By Admin</a></li>
                    <li><a href="booking-done.php">Already visited</a></li>
                    <li><a href="canclled-booking.php">Cancelled</a></li>
                    <li><a href="reservations.php">All Reservations</a></li>
                       
                    </ul>
                </li>
    

                   <li>
                    <a href="#"><i class="fa fa-file" style="color:red;"></i> <span class="nav-label" style="color:yellow;">Reports</span><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        
                        <li><a href="requestcount-report-ds.php">Orders Count</a></li>
                        <li><a href="sales-reports.php">Sales Reports</a></li>
                       
                    </ul>
                </li>
                <li>
                    <a href="#"><i class="fa fa-th-large" style="color:red;" style="color:yellow;"></i> <span class="nav-label" style="color:yellow;">Search</span> <span class="fa arrow"></span></a>
                                       <ul class="nav nav-second-level collapse">
                                     <li> <a href="search.php">Order</a></li>
                                     <li> <a href="search-booking.php">Booking</a></li>
                                    </li>
                                   
               
            </ul>

        </div>
    </nav>