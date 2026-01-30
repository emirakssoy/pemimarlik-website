<?php
/**
 * PE Mimarlik - Contact Form Handler
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get form data
$name = isset($_POST['name']) ? trim(strip_tags($_POST['name'])) : '';
$email = isset($_POST['email']) ? trim(strip_tags($_POST['email'])) : '';
$subject = isset($_POST['subject']) ? trim(strip_tags($_POST['subject'])) : 'Website Contact Form';
$message = isset($_POST['message']) ? trim(strip_tags($_POST['message'])) : '';

// Validate required fields
if (empty($name) || empty($email) || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
    exit;
}

// Load settings for recipient emails
$settingsFile = __DIR__ . '/../data/settings.json';
$recipientEmails = ['aziz@pemimarlik.com.tr', 'selim@pemimarlik.com.tr'];

if (file_exists($settingsFile)) {
    $settings = json_decode(file_get_contents($settingsFile), true);
    if (isset($settings['site']['emails'])) {
        $recipientEmails = array_values($settings['site']['emails']);
    }
}

// Prepare email - send to both recipients
$to = implode(', ', $recipientEmails);
$emailSubject = "PE Mimarlik Website: " . $subject;

$emailBody = "
<html>
<head>
    <title>New Contact Form Submission</title>
</head>
<body>
    <h2>New Contact Form Submission</h2>
    <p><strong>Name:</strong> {$name}</p>
    <p><strong>Email:</strong> {$email}</p>
    <p><strong>Subject:</strong> {$subject}</p>
    <p><strong>Message:</strong></p>
    <p>" . nl2br(htmlspecialchars($message)) . "</p>
    <hr>
    <p><small>Sent from PE Mimarlik website contact form</small></p>
</body>
</html>
";

$headers = [
    'MIME-Version: 1.0',
    'Content-type: text/html; charset=UTF-8',
    'From: PE Mimarlik Website <noreply@pemimarlik.com.tr>',
    'Reply-To: ' . $name . ' <' . $email . '>',
    'X-Mailer: PHP/' . phpversion()
];

// Send email
$sent = mail($to, $emailSubject, $emailBody, implode("\r\n", $headers));

if ($sent) {
    echo json_encode(['success' => true, 'message' => 'Message sent successfully']);
} else {
    // Log the message if email fails (for development)
    $logFile = __DIR__ . '/../data/contact_log.json';
    $logEntry = [
        'date' => date('Y-m-d H:i:s'),
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message
    ];

    $existingLog = [];
    if (file_exists($logFile)) {
        $existingLog = json_decode(file_get_contents($logFile), true) ?: [];
    }
    $existingLog[] = $logEntry;
    file_put_contents($logFile, json_encode($existingLog, JSON_PRETTY_PRINT));

    // Still return success for development (message logged)
    echo json_encode(['success' => true, 'message' => 'Message received']);
}
