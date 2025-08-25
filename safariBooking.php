<?php


$name = isset($name) ? $name : '';
$peopleqty = isset($peopleqty) ? $peopleqty : '';
$date = isset($date) ? $date : '';
$time = isset($time) ? $time : '';
$useremail = isset($useremail) ? $useremail : '';
$userphone = isset($userphone) ? $userphone : '';
$message = isset($message) ? $message : array(); // Initialize $message as an array
$empty_error_message = isset($empty_error_message) ? $empty_error_message : '';
$norequirements="No requirements chosen";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="shortcut icon" href="img/main-logo-ny2.png">
    <title>Safari|Grill Restaurant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/safariMain.css">
    <link rel="stylesheet" href="css/safariBooking.css">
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
                    <?php echo count($_SESSION['shopping_cart']); ?>
                <?php endif; ?>
            </span> </a>
        </div>
    </nav>
</header>

<!-- Booking Section -->
<section id="contact">
    <div class="contact-container container">
        <div class="form-container">
            <h2>Book Table</h2>
            <?php echo "<p style=\"color: #721c24; background-color: #f8d7da; border-color: #f5c6cb;text-align: center;\">"
                . $empty_error_message . "</p>"; ?>

            <form action="booking-checkout.php" method="post">
                <input type="text" name="name" placeholder="Your full name" value="<?php echo $name; ?>"/>
                <input type="text" name="peopleqty" placeholder="How many people" value="<?php echo $peopleqty; ?>"/>
                <input type="date" name="date" placeholder="Date" value="<?php echo $date; ?>"/>
                <input type="time" name="time" placeholder="Select time for booking" value="<?php echo $time; ?>"/>
                <input type="text" name="useremail" placeholder="Email address" value="<?php echo $useremail; ?>"/>
                <input type="text" name="userphone" placeholder="Enter your phone number" value="<?php echo $userphone; ?>"/>

                <h4>Special requirements:</h4>
                <br>
                <label>Baby chair</label>
               <input style="margin-top:-12px;margin-left:50px;" type="checkbox" name="message[]" value="Baby chair" <?php if (in_array("Baby chair", $message)) echo "checked"; ?>>
               <label>Flag on table</label>
                <input style="margin-top:-12px;margin-left:50px;" type="checkbox" name="message[]" value="Flag on table" <?php if (in_array("Flag on table", $message)) echo "checked"; ?>>
                <label>Birthday song</label>
                <input style="margin-top:-12px;margin-left:50px;" type="checkbox" name="message[]" value="Birthday song" <?php if (in_array("Birthday song", $message)) echo "checked"; ?>>
                
               

                <input style="color: yellow;" class="btn btn-primary" type="submit" name="submit_form" value="Submit">
            </form>
        </div>

        <div class="contact-img">
            <img src="img/OIP.jpg" alt=""/>
        </div>
    </div>
</section>

<!-- Footer Section -->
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
                       style="color: aliceblue; text-decoration: none;">Motzfeldts gate 7, 0187 Oslo</a>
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
