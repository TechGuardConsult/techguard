<?php
// Process contact form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $first_name = sanitize_input($_POST['firstName']);
    $last_name = sanitize_input($_POST['lastName']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $subject = sanitize_input($_POST['subject']);
    $message = sanitize_input($_POST['message']);

    // Validate required fields
    $errors = [];
    if (empty($first_name)) $errors[] = "First name is required";
    if (empty($last_name)) $errors[] = "Last name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (empty($subject)) $errors[] = "Subject is required";
    if (empty($message)) $errors[] = "Message is required";

    if (count($errors) === 0) {
        // Send email to admin
        $to = "admin@yourwebsite.com";
        $email_subject = "New Contact Form Submission: $subject";
        
        $email_body = "You have received a new message:\n\n".
                      "Name: $first_name $last_name\n".
                      "Email: $email\n".
                      "Phone: " . ($phone ?: "N/A") . "\n".
                      "Subject: $subject\n\n".
                      "Message:\n$message";

        // Email headers
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        // Send email
        if (mail($to, $email_subject, $email_body, $headers)) {
            http_response_code(200);
            echo "Thank you! Your message has been sent.";
        } else {
            http_response_code(500);
            echo "Oops! Something went wrong. Please try again later.";
        }
    } else {
        http_response_code(400);
        echo implode("<br>", $errors);
    }
} else {
    http_response_code(403);
    echo "There was a problem with your submission. Please try again.";
}

function sanitize_input($data) {
    return htmlspecialchars(trim($data));
}
?>