<?php
  // Simple table booking form handler for Bara Swahili Dishes
  $receiving_email_address = 'baraswahilidishes@gmail.com';

  if ($_POST) {
    $name = strip_tags(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone = strip_tags(trim($_POST['phone']));
    $date = strip_tags(trim($_POST['date']));
    $time = strip_tags(trim($_POST['time']));
    $people = strip_tags(trim($_POST['people']));
    $message = trim($_POST['message']);

    // Check that required data was sent
    if (empty($name) OR empty($phone) OR empty($date) OR empty($time) OR empty($people) OR !filter_var($email, FILTER_VALIDATE_EMAIL)) {
      echo "error";
      exit;
    }

    // Set the recipient email address
    $recipient = $receiving_email_address;

    // Build the email content
    $email_subject = "New Table Booking Request - Bara Swahili Dishes";
    $email_content = "NEW TABLE BOOKING REQUEST\n";
    $email_content .= "========================\n\n";
    $email_content .= "Name: $name\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Phone: $phone\n";
    $email_content .= "Date: $date\n";
    $email_content .= "Time: $time\n";
    $email_content .= "Number of People: $people\n\n";
    
    if (!empty($message)) {
      $email_content .= "Special Requests:\n$message\n";
    }

    // Build the email headers
    $email_headers = "From: $name <$email>";

    // Send the email
    if (mail($recipient, $email_subject, $email_content, $email_headers)) {
      echo "success";
    } else {
      echo "error";
    }
  } else {
    echo "error";
  }
?>
