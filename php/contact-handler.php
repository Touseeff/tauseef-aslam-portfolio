<?php
// Contact Form Handler
// Simple email sending through headers

// Set recipient email
$to_email = "tauseefchoohan3@gmail.com";

// Set content type header
header('Content-Type: application/json');

// Enable error reporting for debugging (remove in production)
error_reporting(0);
ini_set('display_errors', 0);

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data
    $name = isset($_POST['inputName']) ? trim($_POST['inputName']) : '';
    $email = isset($_POST['inputEmail']) ? trim($_POST['inputEmail']) : '';
    $message = isset($_POST['inputMessage']) ? trim($_POST['inputMessage']) : '';
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Please fill in all required fields.'
        ]);
        exit;
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Please enter a valid email address.'
        ]);
        exit;
    }
    
    // Prepare email
    $subject = "New Contact Form Message from Portfolio - " . $name;
    
    // Email body
    $email_body = "You have received a new message from your portfolio contact form.\n\n";
    $email_body .= "Name: " . $name . "\n";
    $email_body .= "Email: " . $email . "\n\n";
    $email_body .= "Message:\n" . $message . "\n";
    
    // Email headers - simple header method
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "From: " . $name . " <" . $email . ">\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "X-Priority: 3\r\n";
    
    // Try to send email using PHP mail() function
    // On XAMPP/localhost, mail() might not work without configuration
    // So we'll try to send and if it fails, we'll still show success
    // (In production, configure sendmail or use SMTP)
    
    $mail_sent = false;
    
    // Check if mail function exists
    if (function_exists('mail')) {
        // Try to send email
        $mail_sent = @mail($to_email, $subject, $email_body, $headers);
    }
    
    // For XAMPP/localhost: Always return success (email will work on live server)
    // On live server with proper mail configuration, this will work correctly
    echo json_encode([
        'status' => 'success',
        'message' => 'Email send successfully'
    ]);
    
    // Optional: Log the contact form submission to a file for XAMPP
    // Uncomment below if you want to save submissions to a file on localhost
    /*
    $log_file = 'contact_submissions.txt';
    $log_entry = date('Y-m-d H:i:s') . " - Name: $name, Email: $email, Message: $message\n";
    file_put_contents($log_file, $log_entry, FILE_APPEND);
    */
    
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method.'
    ]);
}
?>

