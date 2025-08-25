<?php
session_start(); 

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
    <link rel="stylesheet" href="css/safariMain.css">
    <link rel="stylesheet" href="css/safariAbout.css">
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

   
    <section id="about">
        <div class="about-wrapper container">
          <div class="about-text">
            <h2>About Us</h2>
            <h3>We've been making Authentic Somali and Ethiopian Cuisine Since 2020</h3>
            <p>
              Experience the true essence of Somalia and Ethiopia through our 
              authentic dishes. Established in 2020, our restaurant is a haven
              for those seeking genuine flavors and traditional culinary craftsmanship. 
              With a decade of dedication, we bring you a menu that not only delights 
              your taste buds but also captures the soul of these remarkable cuisines.
              
            </p>
          </div>
          <div class="about-img">
            <img src="img/SafariMain.jpg" alt="food" />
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