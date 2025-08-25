<?php

session_start();
$total_price = 0;
$allItems = '';
$items = [];
$status="";

if (isset($_GET['action']) && $_GET['action'] == "remove") {
    

    if (!empty($_SESSION["shopping_cart"])) {
        foreach ($_SESSION["shopping_cart"] as $key => $value) {
            if ($_GET["code"] == $key) {
                unset($_SESSION["shopping_cart"][$key]);
                $status = "<div class='alert alert-danger text-center' style='color:red;'>
                    Product is removed from your cart!</div>";
            }
            if (empty($_SESSION["shopping_cart"])) {
                unset($_SESSION["shopping_cart"]);
            }
        }
    }
}

if (isset($_POST['action']) && $_POST['action'] == "change") {
    foreach ($_SESSION["shopping_cart"] as &$value) {
        if ($value['code'] === $_POST["code"]) {
            $value['quantity'] = $_POST["quantity"];
            break; // Stop the loop after we've found the product
        }
    }
}

if (isset($_POST['action']) && $_POST['action'] == "empty") {
    // Empty the entire shopping cart
    unset($_SESSION["shopping_cart"]);
    $status = "<div class='alert alert-danger text-center'>Your cart is now empty!</div>";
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
    <link rel='stylesheet' href="css/bootstrap.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/safariMain.css">
    <link rel='stylesheet' href="css/style.css">
   
    
    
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
  <h2>Cart</h2>
 
              <?php echo $status; ?>
            
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <?php
          if(isset($_SESSION["shopping_cart"])){
            $total_price = 0;
        ?>
        <div class="mt-2">
          <h4 class="text-center text-info mb-3">Products in your cart!</h4>
          
          <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
              <thead>
                <tr>
                  <th></th>
                  <th>ITEM NAME</th>
                  <th>QUANTITY</th>
                  <th>UNIT PRICE</th>
                  <th>ITEMS TOTAL</th>
                  <th>REMOVE</th>
                  <th>
<form method='post' action=''>
    <input type='hidden' name='action' value="empty" />
    <button type='submit' class="btn btn-sm btn-danger mt-2"><i class="fas fa-trash"></i>&nbsp;&nbsp;Clear Cart</button>
</form>
                </th>
                </tr>
              </thead>
              <tbody>
                <?php
                  foreach ($_SESSION["shopping_cart"] as $product){
                ?>
                  <tr>
                    <td><img src='admin/foodimages/<?php echo $product["image"]; ?>' width="50" height="40" /></td>
                    <td><?php echo $product["name"]; ?><br /></td>
                    <td>
                      <form method='post' action=''>
                        <input type='hidden' name='code' value="<?php echo $product["code"]; ?>" />
                        <input type='hidden' name='action' value="change" />
                        <select name='quantity' class='form-select' onchange="this.form.submit()">
                          <?php
                            for ($i = 1; $i <= 5; $i++) {
                              echo "<option " . ($product["quantity"] == $i ? "selected" : "") . " value='$i'>$i</option>";
                            }
                          ?>
                        </select>
                      </form>
                    </td>
                    <td><?php echo $product["price"] ; ?> Kr</td>
                    <td><?php echo $product["price"]*$product["quantity"]; ?> Kr</td>
                    <td>
                      <a href="?action=remove&code=<?php echo $product["code"]; ?>" class="text-danger lead">
                        <i class="fas fa-trash-alt"></i>
                      </a>
                    </td>
                  </tr>
                  <?php
                    $total_price += ($product["price"]*$product["quantity"]);
                    }
                  ?>
                  <tr>
                    <td colspan="3">
                      <a href="safariMenu.php" class="btn btn-success"><i class="fas fa-cart-plus"></i>&nbsp;&nbsp;Continue Shopping</a>
                    </td>
                    <td colspan="3" align="right">
                      <strong>TOTAL: <?php echo number_format($total_price, 2); ?> Kr</strong>
                    </td>
                    <td>
                      <a href="checkout.php" class="btn btn-primary" <?= ($total_price > 1) ? '' : 'disabled'; ?>>
                        <i class="far fa-credit-card"></i>&nbsp;&nbsp;Checkout
                      </a>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <?php
    } else {
        echo "<h3>Your cart is empty!</h3>";
        echo '<a href="safariMenu.php" class="btn btn-success"><i class="fas fa-cart-plus"></i>&nbsp;&nbsp;Order Here</a>';
        echo '&nbsp;';
    }
?>  
          </div>
        </div>
        &nbsp;
      </div>
      &nbsp;
    </section>
    &nbsp;
    
    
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