<?php
session_start();

// Check if the order was placed successfully
if (isset($_SESSION['order_placed']) && $_SESSION['order_placed']) {
    // Access order details from session
    $booking_data = $_SESSION['booking_data'];
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href= "img/main-logo-ny2.png">
    <title>Safari|Grill Resturant</title>
    

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    
    <link rel="stylesheet" href="css/safariMain.css"/>
    <link rel='stylesheet' href="css/style.css"/>
    <link rel="stylesheet" href="css/sendmail.css">
  
    
  </head>
  <body>
    <header>
      <nav class="navbar">
        <a href="safariHome.php"><img src="img/main-logo.png" style="width: 100px; height: 30px;" class="logo" ></a>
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
          <p><a href="safariHome.php">Home</a></p>
          <p><a href="safariMenu.php">Menu</a></p>
          <p><a href="safariBooking.php">Reservation</a></p>
          <p><a href="safariAbout.php">About Us</a></p>
          <p><a href="safariContact.php">Contact Us</a></p>
          
          
        </ul>
        <div class="cart_div">
          <a href="cart.php"><img style="width: 30px;" src="img/cart-icon.png"/><span> 
          <?php if (isset($_SESSION['shopping_cart'])) : ?>
            <?php echo count($_SESSION['shopping_cart']);; ?>
          <?php endif; ?>
          </span> </a>
        </div>

      </div>
    </div>
  </nav>
      </header>
      <section>
        
		   <?php
      echo '<div class="alert alert-success text-center">';
    echo "  Your order has been successfully placed! Confirmation email has been sent to {$booking_data['email']}.";
    echo '</div>';
    ?>
           
          

			<h4 style="background-color:firebrick; color: #fff; padding: 10px; border-radius: 5px;"><strong> Your Order Number:</strong> <?php echo $booking_data['orderno']; ?></h4>
             &nbsp;  
            <p><strong>Items Purchased :</strong> <?php echo $booking_data['products']; ?></p>
            <p><strong>Total Price :</strong> <?php echo $booking_data['total_price']; ?> Kr</p>
            <p><strong>Order Time :</strong> <?php echo $booking_data['orderTime']; ?></p>
            <p><strong>Pickup Time Estimated : </strong> <?php echo $booking_data['pickupTime']; ?></p>
            <p><strong>Order Status :</strong> <?php echo $booking_data['orderStatus']; ?></p>  
            <h4>Thank You we're glad you chose to shop with us!😊</h4>   
            &nbsp;             
            <h4 style="background-color: green; color: #fff; padding: 10px; border-radius: 5px;">
    You can check your order status for more details <a href="order-search.php" style="color: yellow; text-decoration: none;">Click here</a>
</h4>

    </div>
      </section>
     <!-- section footer --> 
     <section class="footer">
      
      <div class="footer-row">
      <div class="footer-col">
      <a href="#"><img src="img/main-logo.png" style="width: 100px; height: 30px;margin-top:-7px;" class="logo"></a>
      <ul class="links">
     <li><i style="color: yellow;padding-top:-10px;" class="fas fa-utensils"></i>
          <a href="https://maps.google.com/?q=Motzfeldts+gate+7,0187+Oslo" target="_blank" 
             style="color: aliceblue; text-decoration: none;">Safari Grill Restaurant As</a>
      </li>
        <li>
            <i style="color: red;" class="fas fa-map-marker-alt"></i>
            <a href="https://maps.google.com/?q=Motzfeldts+gate+7,0187+Oslo" target="_blank" 
            style="color: aliceblue; text-decoration: none;"> Motzfeldts gate 7, 0187 Oslo</a>
        </li>
      </ul>
      </div>


        <div class="footer-col">
          <h4>Opening Hours</h4>
          <ul class="links">
            <li style="color:aliceblue;"><i style="color:green;" class="fas fa-clock"></i> Monday-Friday: 10:00-23:00</li>
            <li style="color:aliceblue;"><i style="color: orange;" class="fas fa-clock"></i> Saturday-Sunday: 11:00-23:00</li>  
          </ul>
        </div>

        <div class="footer-col">
          <h4>Links</h4>
          <ul class="links">
            <li><a href="Booking-search.php">Your Booking</a></li>
            <li><a href="order-search.php">Your Order</a></li>
            <li><a href="#">Privacy Policy</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Fooddora</h4>
          <a href="https://www.foodora.no/restaurant/dnge/safari-grill-restaurant" target="_blank"><img style="width: 50px;padding-top:22px; " src="img/foodora.png" ></a>
          
          
          <div style="margin-top:15px;" class="icons">
            <i class="fa-brands fa-facebook-f"></i>
            <i class="fab fa-instagram"></i>
            <i class="fab fa-youtube"></i>
            <i class="fab fa-tiktok"></i>
          </div>
        </div>
      </div>
    </section>
</body>
</html>
<?php
    // Clear session variables
    unset($_SESSION['order_placed']);
    unset($_SESSION['booking_data']);
} else {
    // Redirect users if they access the thank you page directly without placing an order
    header("Location: order-search.php");
    exit();
}
?>
