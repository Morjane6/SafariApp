
<?php
$empty_error_message = isset($empty_error_message) ? $empty_error_message : '';
$name = $_POST['name'];
$peopleqty = $_POST['peopleqty'];
$date = $_POST['date'];
$time = $_POST['time'];
$useremail = $_POST['useremail'];
$userphone = $_POST['userphone'];
$message = isset($_POST['message']) ? $_POST['message'] : []; // Initialize as empty array if not set

$empty_error_message = ''; // Initialize error message
$bookingTime = date("H:i, jS F Y");


// Check if any field is empty
if (empty($name) || is_numeric($name)) {
    $empty_error_message .= "Please enter your fullname.<br>";
}
if (empty($peopleqty) || !is_numeric($peopleqty) || $peopleqty < 0) {
    $empty_error_message .= "Please enter a valid quantity for people.<br>";
}
if (empty($date) || !strtotime($date) || strtotime($date) < strtotime("today")) {
    $empty_error_message .= "Please enter a valid date that is not in the past.<br>";
} elseif (strtotime($date) == strtotime("today")) {
    $empty_error_message .= "Booking for today is not allowed.<br>";
}

if (empty($time)) {
    $empty_error_message .= "Please enter a valid time.<br>";
}


if (empty($useremail) || !filter_var($useremail, FILTER_VALIDATE_EMAIL)) {
    $empty_error_message .= "Please enter a valid email address.<br>";
}
if (empty($userphone) || !is_numeric($userphone) || strlen($userphone) < 8) {
  $empty_error_message .= "Please enter a valid phone number (at least 8 digits).<br>";
}


// If there are errors, include the form again with the error message
if (!empty($empty_error_message)) {
    include('safariBooking.php');
    exit();
}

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
    <link rel="stylesheet" href="css/safariBooking.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
    .btn {
        padding: 10px 30px;
        border-radius: 5px;
        cursor: pointer;
        border: none;
        color: white;
        font-weight: bold;
    }

    .btn-primary {
        background-color: #007bff;
    }

    .btn-danger {
        background-color: #dc3545;
    }
</style>
    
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
    <!-- Display empty error message -->
    <?php echo "<h4 style=\"color: #721c24; background-color: #f8d7da; border-color: #f5c6cb;text-align: center;\">$empty_error_message</h4>"; ?>
    <!-- Booking results -->
    <h1 style="color: red;">Safari Grill Restaurant</h1>
    <h2>Booking Results</h2>
    <?php
    // Display booking details
    echo "------------------------------------------<br>";
    echo '<h3 style="color:orange; text-transform: uppercase; font-size: 1.5rem; font-weight: 700;text-align: center;">Your booking is as follows:</h3>';
    echo '<h4 style="text-align: center;">Your name is:<br><span style="color: #444;">' . $name . '</span></h4><br>';
    echo '<h4 style="text-align: center;">Number of people is:<br><span style="color: #444;">' . $peopleqty . '</span></h4><br>';
    echo '<h4 style="text-align: center;">Your booking date is:<br><span style="color: #444;">' . $date . '</span></h4><br>';
    echo '<h4 style="text-align: center;">Your booking time is:<br><span style="color: #444;">' . $time . '</span></h4><br>';
    echo '<h4 style="text-align: center;">Your email address is:<br><span style="color: #444;">' . $useremail . '</span></h4><br>';
    echo '<h4 style="text-align: center;">Your phone number is:<br><span style="color: #444;">' . $userphone . '</span></h4><br>';
    echo '<h4 style="text-align: center;">Special requirements:<br></h4>';
    echo '<div>'; // Start div for requirements
    // Check if $message is an array and not null
    if (!empty($message)) {
        // Loop through each requirement
        foreach ($message as $msg) {
          echo '<h4><span style="color: #444;">' . htmlspecialchars($msg) .'</span><h4>';

        }
    } else {
        echo '<h4><span style="color: #444;">No requirements chosen</span></h4><br>'; // Output if no requirements chosen
    }
    echo '</div>'; // Close div for requirements
    echo "------------------------------------------<br>";
    ?>

    <!-- Form to confirm booking -->
    <form action="bookingConfirmation.php" method="post">
        <!-- Hidden inputs for booking details -->
        <input type="hidden" name="name" value="<?php echo htmlspecialchars($name); ?>">
        <input type="hidden" name="peopleqty" value="<?php echo htmlspecialchars($peopleqty); ?>">
        <input type="hidden" name="date" value="<?php echo htmlspecialchars($date); ?>">
        <input type="hidden" name="time" value="<?php echo htmlspecialchars($time); ?>">
        <input type="hidden" name="useremail" value="<?php echo htmlspecialchars($useremail); ?>">
        <input type="hidden" name="userphone" value="<?php echo htmlspecialchars($userphone); ?>">
        <?php foreach ($message as $msg) : ?>
            <input type="hidden" name="message[]" value="<?php echo htmlspecialchars($msg); ?>">
        <?php endforeach; ?>
        <!-- Back button -->
        <button class="btn btn-danger" type="button" onclick="window.history.back()">Back</button>
        <!-- Confirm button -->
        <input class="btn btn-primary" type="submit" value="Confirm"/>
    </form>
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