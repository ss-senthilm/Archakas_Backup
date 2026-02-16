<?php

$receiving_email_address = 'archakasltd@gmail.com';

if (file_exists($php_email_form = '../assets/vendor/php-email-form/php-email-form.php')) {
    include($php_email_form);
} else {
    die('Unable to load the "PHP Email Form" Library!');
}

$user_email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email address');
}

/* -------------------------
   1. EMAIL TO COMPANY
--------------------------*/
$adminMail = new PHP_Email_Form;
$adminMail->ajax = true;
$adminMail->to = $receiving_email_address;
$adminMail->from_name = 'Newsletter Subscription';
$adminMail->from_email = $receiving_email_address;
$adminMail->subject = 'New Newsletter Subscription';

// $adminMail->add_message(
//     "A new user has subscribed to the newsletter.\n\nEmail: $user_email",
//     'Subscription Details'
// );

$adminMail->send();

/* -------------------------
   2. EMAIL TO USER
--------------------------*/
$userMail = new PHP_Email_Form;
$userMail->ajax = true;
$userMail->to = $user_email;
$userMail->from_name = 'Archakas Team';
$userMail->from_email = $receiving_email_address;
$userMail->subject = 'Thank you for subscribing to Archakas';

// $userMail->add_message(
//     "Dear Subscriber,\n\nThank you for subscribing to the Archakas newsletter.
// You will now receive updates about our services, announcements, and important information.\n\nWarm regards,\nArchakas Team",
//     'Welcome Message'
// );

echo $userMail->send();

?>
