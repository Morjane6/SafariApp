<?php 

include('db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="img/main-logo-ny2.png">
    <title>Safari|Grill Restaurant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/safariMain.css">
    <link rel="stylesheet" href="css/style.css">
   
      
     
     
      <link rel="stylesheet" href="assets/css/responsive.css">
    
    <style>
        /* Order Details Section */


h2 {
    margin-top: 40px;
}

/* Card Styles */
.card {
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Adding shadow for depth */
}

.card-header {
    background-color: blue;
    color: white;
    padding: 10px;
    border-top-left-radius: 5px;
    border-top-right-radius: 5px;
}

.card-title {
    font-size: 1.5rem;
    margin: 0;
}

.card-body {
    padding: 20px;
}

/* Order Item Styles */
.order-item {
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 10px;
    background-color: #f9f9f9;
}

.order-thumb img {
    width: 100px; /* Adjust image width as needed */
    height: auto; /* Maintain aspect ratio */
    border-radius: 5px;
}

.order-info {
    padding-left: 20px; /* Spacing between image and info */
}

.red-clr {
    color: red;
    font-weight: bold;
}

.processing {
    background-color: yellow;
    padding: 5px 10px;
    border-radius: 3px;
    color: black;
}

.brd-rd2 {
    border-radius: 2px;
    padding: 5px 10px;
    background-color: blue;
    color: white;
    text-decoration: none;
}

.brd-rd2:hover {
    background-color: darkblue;
}

/* Additional Styles */
h5 {
    color: red;
    margin-top: 10px;
}

    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <a href="safariHome.php">
                <img src="img/main-logo.png" style="width: 100px; height: 30px;" class="logo">
            </a>
            <input type="checkbox" id="menu-toggler">
            <label for="menu-toggler" id="hamburger-btn">
                <div style="width: 24px; height: 24px;">
                    <div style="width: 100%; height: 2px; background-color: yellow;"></div>
                    <div style="width: 100%; height: 2px; background-color: yellow; margin-top: 4px;"></div>
                    <div style="width: 100%; height: 2px; background-color: yellow; margin-top: 4px;"></div>
                    <div style="width: 100%; height: 2px; background-color: yellow; margin-top: 4px;"></div>
                </div>
            </label>
            <ul class="all-links">
                <li><a href="safariHome.php">Home</a></li>
                <li><a href="safariMenu.php">Menu</a></li>
                <li><a href="safariBooking.php">Reservation</a></li>
                <li><a href="safariAbout.php">About Us</a></li>
                <li><a href="safariContact.php">Contact Us</a></li>
            </ul>
            <div class="cart_div">
                <a href="cart.php"><img style="width: 30px;" src="img/cart-icon.png"/><span> 
                <?php if (isset($_SESSION['shopping_cart'])) : ?>
                    <?php echo count($_SESSION['shopping_cart']); ?>
                <?php endif; ?>
                </span></a>
            </div>
        </nav>
    </header>
   <body itemscope>
      
   
      <section>
       <h2 style=" margin-top: 40px; ">Booking Details</h2>
   
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"> Search Results against '<?php echo $_POST['searchdata'];?>'</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
        <?php
    $sdata = $_POST['searchdata'];
    $query = mysqli_query($con, "SELECT * FROM tbooking WHERE bookingNo LIKE '%$sdata%'");
    if(mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_array($query)) {
?>
            <div class="order-item brd-rd5">
                <div class="order-thumb brd-rd5">
                    <a href="#" title="" itemprop="url"><img src="assets/images/booking.jpg" alt="booking-img1.jpg" itemprop="image"></a>
                </div>
                <div class="order-info">
                <span class="red-clr"><b>Booking Date :</b> <?php echo $row['bookingDate'] . ' ' . $row['bookingTime']; ?></span>
                    <h4 itemprop="headline"><a href="#" title="" itemprop="url">Booking # <?php echo $row['bookingNo']; ?></a></h4>
                    <span class="processing brd-rd3">
                    <?php 
                        $status = $row['bookingStatus'];
                        if ($status == '') {
                            echo "Waiting for Restaurant confirmation";   
                        } else {
                            echo $status;
                        }
                    ?>
                    </span>
                    <a class="brd-rd2" href="booking-details.php?onumber=<?php echo $row['bookingNo']; ?>" title="Booking Detail" itemprop="url">Order Details</a>
                </div>
            </div>
<?php
        }
    } else {
        echo "<h5 style='color:red'>No order found</h5>";
    }
?>


      </section>
      
          
      </main>
      <script src="assets/js/jquery.min.js"></script>
      <script src="assets/js/bootstrap.min.js"></script>
      <script src="assets/js/plugins.js"></script>
      <script src="https://maps.googleapis.com/maps/api/js?v=3.exp"></script>
      <script src="assets/js/google-map-int.js"></script>
      <script src="../../www.google.com/recaptcha/api.js"></script>
      <script src="assets/js/main.js"></script>
   </body>
</html>