<?php
  // Simple contact form handler for Bara Swahili Dishes
  $receiving_email_address = 'baraswahilidishes@gmail.com';

  if ($_POST) {
    $name = strip_tags(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_POST['subject']));
    $message = trim($_POST['message']);

    // Check that data was sent
    if (empty($name) OR empty($message) OR !filter_var($email, FILTER_VALIDATE_EMAIL)) {
      echo "error";
      exit;
    }

    // Set the recipient email address
    $recipient = $receiving_email_address;

    // Build the email content
    $email_subject = "New contact from website: $subject";
    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Subject: $subject\n\n";
    $email_content .= "Message:\n$message\n";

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
