<?php
session_start();

$sender = ''; // Initialize sender variable

// Check if the form is submitted
if (isset($_POST['send'])) {
    // Access user entered data
    $recipient = "mohammed.morjane@hotmail.com"; // Set recipient email
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $sender = $_POST['sender']; // Get sender email

    // Validate form fields
    if (empty($sender) || !filter_var($sender, FILTER_VALIDATE_EMAIL) || empty($subject) || empty($message)) {
        $error_message = "All inputs are required and a valid email address is needed!";
    } else {
        // Send mail
        if (mail($recipient, $subject, $message, "From: $sender")) {
            $success_message = "Your mail successfully sent to Safari Grill Restaurant";
        } else {
            $error_message = "Failed while sending your mail!";
        }
    }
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
    <link rel="stylesheet" href="css/sendmail.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/safariMain.css">
    <link rel="stylesheet" href="css/safariContact.css">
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
   
    
      <section id="contact">
        <div class="contact-container container">
            <div class="form-container">
                <h2>Contact Us</h2>
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger text-center">
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success text-center">
                        <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                <form action="" method="POST">
                    <input class="form-control" name="sender" type="email" placeholder="Your Email" value="<?php echo $sender ?>">
                    <input class="form-control" name="email" type="hidden" placeholder="Recipient" value="mohammed.morjane@hotmail.com">
                    <input class="form-control" name="subject" type="text" placeholder="Subject">
                    <textarea cols="30" rows="5" class="form-control" name="message" placeholder="Compose your message.."></textarea>
                    <input style="color: yellow;" class="btn btn-primary" type="submit" name="send" value="Send">
                </form>
            </div>
            <div class="contact-img">
                <img src="img/contact-image.jpg" alt="" />
            </div>
        </div>
    </section>
    
  
 
        <section>
          <h2 style="margin-top: -150px;padding-bottom:15px;">Contact us via</h2>
         
            
            
                  
          <p>
    <a href="mailto:safarigrill2020@hotmail.com" target="_blank" style="color:rgb(99, 193, 224); text-decoration: none;">
        <i class="fas fa-envelope"></i>  </a> safarigrill2020@hotmail.com
  
</p>

                      <p><a href="tel:+4740077139"><i style="color: rgb(133, 206, 22);" class="fas fa-phone"></i></a> (+47) 40077139 </p>
                      <p><a href="tel:+4794083320"> <i  style="color:green;" class="fas fa-phone"></i></a>  (+47) 94083320</p>
                      
               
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