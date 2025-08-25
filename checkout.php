<?php
    session_start();
    $empty_error_message = isset($empty_error_message) ? $empty_error_message : '';
    $total_price = 0;
    $allItems = '';
    $items = [];

    // Get product information from the session
    if(isset($_SESSION["shopping_cart"])) {
        foreach ($_SESSION["shopping_cart"] as $product) {
            $allItems .= $product["name"] . ', ';
            $total_price += ($product["price"] * $product["quantity"]);
        }
        $allItems = rtrim($allItems, ', '); // Remove trailing comma
    }
    
                        // Get the current time
                         $orderTime = date("H:i, jS F Y", strtotime("+5 hours"));

                        
                         $pickupTime = strtotime($orderTime . " +30 minutes");
                           
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href= "img/main-logo-ny2.png">
    <title>Safari|Grill Resturant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel='stylesheet' href="css/bootstrap.css"/>
    <link rel="stylesheet" href="css/safariMain.css">
    <link rel="stylesheet" href="css/style.css">
    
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
          <li><a href="safariHome.php">Home</a></li>
          <li><a href="safariMenu.php">Menu</a></li>
          <li><a href="safariBooking.php">Reservation</a></li>
          <li><a href="safariAbout.php">About Us</a></li>
          <li><a href="safariContact.php">Contact Us</a></li>
          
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
 <?php echo "<h4 style=\"color: #721c24; background-color: #f8d7da; border-color: #f5c6cb;text-align: center;\">" .$empty_error_message."</h4>";?>
  <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 px-4 pb-4" id="order">
                    <h3 class="text-center text-info p-2">Complete your order!</h3>
                   
                    <div class="jumbotron p-3 mb-2 text-center">
                        <h6 class="lead"><b>Product(s) : </b><?= $allItems; ?></h6>
                        <h6 class="lead"><b>Delivery : </b>Pick Up</h6>

                        <h6 class="lead"><b>Order time and date : </b><?=   $orderTime; ?></h6>
                        <h6 class="lead"><b>You can pickup your Orderer at : </b><?= date('H:i, jS F Y', $pickupTime); ?> Estimated</h6>
                        <h5><b>Total Amount To Pay : </b><?= number_format($total_price, 2) ?> Kr</h5>
                    </div>
        <form action="orderComfirmation.php" method="post" id="placeOrder">
          <input type="hidden" name="products" value="<?= $allItems; ?>">
          <input type="hidden" name="grand_total" value="<?= $total_price; ?>">
          <input type="hidden" name="orderTime" value="<?= $orderTime; ?>">
          <div class="form-group">
            <input type="text" name="name" class="form-control" placeholder="Enter Name" required>
          </div>
          <div class="form-group">
            <input type="email" name="email" class="form-control" placeholder="Enter E-Mail" required>
          </div>
          <div class="form-group">
            <input type="tel" name="phone" class="form-control" placeholder="Enter Phone" required>
          </div>
          <div class="form-group">
            <textarea name="address" class="form-control" rows="3" cols="10" placeholder="Enter Address Here"></textarea>
          </div>
          <h6 class="text-center lead">Select Payment Mode</h6>
          <div class="form-group">
            <select name="pmode" class="form-control" required>
              <option value="" selected disabled>-Select Payment Mode-</option>
              <option value="Pay On PickUp">Pay On PickUp</option>
              <option value="Vipps">Vipps</option>
              <option value="Cards">Debit/Credit Card</option>
            </select>
          </div>
          <div class="form-group">
          <input type="submit" id="placeOrderBtn" name="submit" value="Place Order" class="btn btn-danger btn-block">

          </div>
        </form>
      </div>
    </div>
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