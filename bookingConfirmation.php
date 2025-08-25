
<?php
include('db.php');
session_start(); 




// Function to send email confirmation
function sendConfirmationEmail($to, $subject, $message) {
  $headers = 'From: your_email@example.com' . "\r\n" .
             'Reply-To: your_email@example.com' . "\r\n" .
             'X-Mailer: PHP/' . phpversion();

  return mail($to, $subject, $message, $headers);
}



// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Initialize variables with form data
  $name = $_POST['name'];
  $peopleqty = $_POST['peopleqty'];
  $date = $_POST['date'];
  $time = $_POST['time'];
  $useremail = $_POST['useremail'];
  $userphone = $_POST['userphone'];
  $message = isset($_POST['message']) ? (array)$_POST['message'] : [];
  $messageText = '';

// Check if any requirements are chosen
if (empty($message)) {
    $messageText = "No requirements chosen"; // Set message text accordingly
} else {
    $messageText = implode(', ', $message); // If requirements are chosen, implode them into a string
}

  // Generate booking number
  $bookingno = mt_rand(10000000, 99999999);
  $bookingstatus = "Booking has been successfully placed";
// Insert data into tbooking table
$insert = $con->query("INSERT INTO tbooking(bookingNo, fullName, emailId, phoneNumber, bookingDate, bookingtime, noPerson, message, bookingStatus) VALUES ('$bookingno', '$name', '$useremail', '$userphone', '$date', '$time', '$peopleqty', ' $messageText ', '$bookingstatus')");

// Additional actions after successful booking, if any
if ($insert) {
    // Prepare email content
$to = $useremail; // The recipient's email address
$subject = 'Booking Confirmation';
$text = "Dear $name,\n\n";
$text .= "Your booking has been successfully placed!\n\n";
$text .= "Thank you for your booking with us. Your booking number is: $bookingno.\n\n";
$text .= "Booking date: $date\n";
$text .= "Booking time: $time\n\n";
$text .= "We look forward to seeing you!\n\n";

// Set email headers
$headers = $heade .= 'From:SafariGrillRestaurant<noreply@safari-africanfood.free.nf>'."\r\n".
           'Reply-To: SafariGrillRestaurant<noreply@safari-africanfood.free.nf>' . "\r\n" .
           'X-Mailer: PHP/' . phpversion();

// Send email confirmation
$emailSent = mail($to, $subject, $text, $headers);


    
    if ($emailSent) {
      $_SESSION['booking_placed'] = true;
      $_SESSION['booking_data'] = [
          'bookingNo' => $bookingno,
          'fullName' => $name,
          'email' => $useremail,
          'phoneNumber' => $phone,
          'bookingDate' => $date,
          'bookingtime' => $time,
          'noPerson' =>$peopleqty,
          'message' =>  $messageText ,
          'bookingStatus' => $bookingstatus
          
      ];
      header("Location: confirmation.php");
      exit();
  } else {
      $_SESSION['email_error'] = true;
      header("Location:confirmation.php");
      exit();
  }
} else {
  $_SESSION['db_error'] = true;
  header("Location:  safariBooking.php");
  exit();
}
} else {
header("Location:  safariBooking.php");
exit();
}
?>




	
	
