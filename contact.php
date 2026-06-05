<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$name = $_POST['name'] ?? '';
	$email = $_POST['email'] ?? '';
	$subject = $_POST['subject'] ?? '';
	$message = $_POST['message'] ?? '';

	$to = "digitalkovas@gmail.com";
	$email_subject = "Kovas Digital Contact: " . $subject;

	$body = "Name: " . $name . "\n";
	$body .= "Email: " . $email . "\n";
	$body .= "Subject: " . $subject . "\n";
	$body .= "Message:\n" . $message . "\n";

	$headers = "From: " . $email . "\r\n";
	$headers .= "Reply-To: " . $email . "\r\n";

	mail($to, $email_subject, $body, $headers);

	header("Location: success.html");
	exit();
} else {
	// If someone tries to open contact.php directly
	header("Location: contact.html");
	exit();
}
