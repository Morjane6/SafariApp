<?php

session_start();
include('db.php');
$status="";
if (isset($_POST['code']) && $_POST['code']!=""){
$code = $_POST['code'];
$result = mysqli_query($con,"SELECT * FROM `products` WHERE `code`='$code'");
$row = mysqli_fetch_assoc($result);
$name = $row['name'];
$code = $row['code'];
$price = $row['price'];
$image = $row['image'];
$flag= $row['flag'];

$cartArray = array(
	$code=>array(
	'name'=>$name,
	'code'=>$code,
	'price'=>$price,
	'quantity'=>1,
	'image'=>$image,
  'flag'=>$flag
  )
);

if(empty($_SESSION["shopping_cart"])) {
	$_SESSION["shopping_cart"] = $cartArray;
	$status = "<div class='alert alert-success text-center'>Product is added to your cart!</div>";
  
}else{
	$array_keys = array_keys($_SESSION["shopping_cart"]);
	if(in_array($code,$array_keys)) {
		$status = "<div class='alert alert-danger text-center'>
		Product is already added to your cart!</div>";	
	} else {
	$_SESSION["shopping_cart"] = array_merge($_SESSION["shopping_cart"],$cartArray);
	$status = "<div class='alert alert-success text-center'>Product is added to your cart!</div>";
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/safariMain.css">
    <link rel="stylesheet" href="css/safariHome.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/sendmail.css">
    <style>
      .dropdown {
  position: relative;
  display: inline-block;
}

.dropdown-content {
  display: none;

  position: absolute;
    top: 4px; /* Adjust this value as needed */
    right: -100px;

 

  
  z-index: 2;
}

.dropdown-content a {
  color: black;
  padding: 0px 4px;
  color:yellow;
  text-decoration: none;
  display: block;
}

.dropdown:hover .dropdown-content {
  display: block;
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
          <li class="dropdown">
  <a href="#"><img style="width: 30px;" src="img/download.png"/></a>
  <div class="dropdown-content">
    <a href="admin" target="_blank">Admin</a>
    <a href="order-search.php">My order</a>
    <a href="Booking-search.php">My booking</a>
  </div>
</li>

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

   

    <section class="homepage" id="home">
      <img src="img/Fir-Fir Tibs - Copy (2).jpg" alt="Safari" class="background-image">
        
        <img src="img/Kylling& RisSpaghetti - Copy.jpg" alt="Safari" class="background-image">
        <img src="img/2023-09-20 - Copy.jpg" alt="Safari" class="background-image">
        
      <div class="content">
        <div class="text">
          <h1>Welcome to Safari</h1>
          <h4 style="font-family:'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;">
          Enjoy Ethiopian and Somalian Food</h4>
        </div>
      </div>
      
    </section>
   
    <section style="padding: 7px;" class="menu" id="menu">
    
        <?php echo $status; ?>
    
      <h2 style="padding-bottom: 20px;">POPULAR Dishes</h2>
      
      
    <div  class="cards">
   
<?php


$result = mysqli_query($con, "SELECT * FROM `products` WHERE id IN (1, 3, 2, 4) ORDER BY FIELD(id, 1, 3, 2, 4)");


while ($row = mysqli_fetch_assoc($result)) {
  echo "<div class='card'>
        <form method='post' action=''>
        <input type='hidden' name='code' value='" . $row['code'] . "' /> 
        <div class='image'><img src='admin/foodimages/" . $row['image'] . "' /></div> 
        <div class='name'><h1>" . $row['name'] . "</h1></div>
        <div class='price'>" . $row['price'] . " Kr</div>
        <div class='description'>" . $row['description'] . "</div>
        <div class='flag'><img style='width:50px; height:40px;' src='admin/foodimages/". $row['flag'] . "'/></div>
        <button type='submit' class='buy'>Add to Cart</button>
        </form>
        
        </div>";
}
mysqli_close($con);
?>
      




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
            <li><a href="Privacy_Policy.php">Privacy Policy</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Fooddora</h4>
          <a href="https://www.foodora.no/restaurant/dnge/safari-grill-restaurant" target="_blank"><img style="width: 50px;padding-top:22px; " src="img/foodora.png" ></a>
          
          
          <div style="margin-top:15px;" class="icons">
          <a href="media.php" target="_blank"> <i class="fa-brands fa-facebook-f"></i></a>
            <a href="media.php" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="media.php" target="_blank"> <i class="fab fa-youtube"></i></a>

         
          </div>
        </div>
      </div>
    </section>

    <script>
      var indexValue = 0;
      function slideShow(){
        setTimeout(slideShow, 2500);
        var x;
        const img = document.querySelectorAll(".homepage img"); // Only select images inside the .homepage section
        for(x = 0; x < img.length; x++){
          img[x].style.display = "none";
        }
        indexValue++;
        if(indexValue >= img.length){indexValue = 0}
        img[indexValue].style.display = "block";
      }
      slideShow();
    </script>
   
  
  </body>
</html>