
<?php
session_start();
include('db.php');
$empty_error_message = '';
// At the beginning of orderComfirmation.php or wherever you process the form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $totalPrice = $_POST['grand_total'];
    $products = $_POST['products'];

    // Check if total price is 0 or no products are set
    if ($totalPrice == 0 || empty($products)) {
        $empty_error_message .= "You can not place order,Your cart is emty.<br>";
       
        if (!empty($empty_error_message)) {
            include('checkout.php');
            exit();
        }
    }

    // Proceed with order processing if validation passes
}


// Function to send email confirmation
function sendConfirmationEmail($to, $subject, $message) {
    $headers = 'From: your_email@example.com' . "\r\n" .
               'Reply-To: your_email@example.com' . "\r\n" .
               'X-Mailer: PHP/' . phpversion();

    return mail($to, $subject, $message, $headers);
}

// Clear the shopping cart session data
unset($_SESSION['shopping_cart']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Process form submission
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $pmode = $_POST["pmode"];
    $products = $_POST["products"];
    $total_price = $_POST["grand_total"];
    $orderTime = $_POST["orderTime"];

    // Generate order number
    $orderno = mt_rand(10000000, 99999999);
    $pickupTime = strtotime($orderTime . " +30 minutes");
    $orderStatus = "Order has been successfully placed";

    // Insert data into orders table
    $insert = $con->query("INSERT INTO orders (orderno, name, email, phone, pmode, products, amount_paid, orderstatus) VALUES ('$orderno', '$name', '$email', '$phone', '$pmode', '$products', '$total_price','$orderStatus')");
    if ($insert) {
        // Prepare email content
        $to = $email; 
        $subject = 'Order Confirmation';
        $message = "Dear $name,\n\n";
        $message .= "Your order has been successfully placed!\n\n";
        $message .= "Order Number: $orderno\n";
        $message .= "Products Ordered: $products\n";
        $message .= "Order Time: $orderTime\n";
        $message .= "Pickup Time: " . date('H:i, jS F Y', $pickupTime) . "\n";
        $message .= "Total Amount: $total_price Kr\n\n";
        $message .= "Thank you for shopping with us!\n\n";
        
        // Set email headers
$headers = $heade .= 'From:SafariGrillRestaurant<noreply@safari-africanfood.free.nf>'."\r\n".
'Reply-To: SafariGrillRestaurant<noreply@safari-africanfood.free.nf>' . "\r\n" .
'X-Mailer: PHP/' . phpversion();

        // Send email confirmation
      // Send email confirmation
$emailSent = mail($to, $subject, $message, $headers);


        if ($emailSent) {
            $_SESSION['order_placed'] = true;
            $_SESSION['booking_data'] = [
                'orderno' => $orderno,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'total_price' => $total_price,
                'pmode' => $pmode,
                'products' => $products,
                'orderTime' => $orderTime,
                'pickupTime' => date('H:i, jS F Y', $pickupTime),
                'orderStatus' => $orderStatus
                
            ];
            header("Location: thank_you.php");
            exit();
        } else {
            $_SESSION['email_error'] = true;
            header("Location:thank_you.php");
            exit();
        }
    } else {
        $_SESSION['db_error'] = true;
        header("Location:  checkout.php");
        exit();
    }
} else {
    header("Location:  checkout.php");
    exit();
}
?>


