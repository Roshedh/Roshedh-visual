<?php
// Set headers for CORS and JSON response
// Restrict to same-origin requests only (update $allowedOrigins for production domain)
$allowedOrigins = [
    'http://localhost:8080',
    'http://localhost',
    'http://127.0.0.1',
];
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
if (in_array($origin, $allowedOrigins, true)) {
    header("Access-Control-Allow-Origin: " . $origin);
} else {
    header("Access-Control-Allow-Origin: ");
}
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Handle OPTIONS preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Ensure the request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "error" => "Method Not Allowed"]);
    exit();
}

// Import PHPMailer files
require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load SMTP config
$configPath = __DIR__ . '/config.php';
if (!file_exists($configPath)) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "Configuration file missing on server."]);
    exit();
}
$config = require $configPath;

// Get POST content
$inputData = json_decode(file_get_contents("php://input"), true);

$name = isset($inputData['name']) ? trim($inputData['name']) : '';
$email = isset($inputData['email']) ? trim($inputData['email']) : '';
$subject = isset($inputData['subject']) ? trim($inputData['subject']) : '';
$message = isset($inputData['message']) ? trim($inputData['message']) : '';

// Validation
if (empty($name) || empty($email) || empty($message)) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Missing required form fields (name, email, message)."]);
    exit();
}

// Length validation — prevent oversized payloads
if (mb_strlen($name) > 150 || mb_strlen($email) > 254 || mb_strlen($subject) > 300 || mb_strlen($message) > 5000) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Input exceeds maximum allowed length."]);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Invalid email address format."]);
    exit();
}

// Create new PHPMailer instance
$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = $config['smtp_host'];
    $mail->SMTPAuth   = $config['smtp_auth'];
    $mail->Username   = $config['smtp_username'];
    $mail->Password   = $config['smtp_password'];
    $mail->SMTPSecure = $config['smtp_secure'];
    $mail->Port       = $config['smtp_port'];

    // Recipients
    $mail->setFrom($config['smtp_username'], 'Roshedh Visuals Contact Form');
    $mail->addAddress($config['to_email']);
    $mail->addReplyTo($email, $name);

    // Content
    $mail->isHTML(true);
    
    // HTML email body
    $emailSubject = empty($subject) ? "New Contact Message from " . htmlspecialchars($name) : htmlspecialchars($subject);
    $mail->Subject = $emailSubject;

    $htmlBody = "
    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px;'>
        <h2 style='color: #ea580c; border-bottom: 2px solid #ea580c; padding-bottom: 10px;'>New Contact Form Submission</h2>
        <table style='width: 100%; border-collapse: collapse; margin-top: 15px;'>
            <tr>
                <td style='padding: 8px 0; font-weight: bold; width: 120px;'>Name:</td>
                <td style='padding: 8px 0;'>" . htmlspecialchars($name) . "</td>
            </tr>
            <tr>
                <td style='padding: 8px 0; font-weight: bold;'>Email:</td>
                <td style='padding: 8px 0;'><a href='mailto:" . htmlspecialchars($email) . "'>" . htmlspecialchars($email) . "</a></td>
            </tr>
            <tr>
                <td style='padding: 8px 0; font-weight: bold;'>Subject:</td>
                <td style='padding: 8px 0;'>" . htmlspecialchars($emailSubject) . "</td>
            </tr>
        </table>
        <div style='margin-top: 20px; padding: 15px; background-color: #f9f9f9; border-left: 4px solid #ea580c; border-radius: 4px;'>
            <p style='margin: 0; font-weight: bold; margin-bottom: 8px; color: #4b5563;'>Message Body:</p>
            <p style='margin: 0; white-space: pre-wrap; line-height: 1.6; color: #1f2937;'>" . nl2br(htmlspecialchars($message)) . "</p>
        </div>
        <p style='margin-top: 25px; font-size: 11px; color: #9ca3af; text-align: center;'>Sent automatically from Roshedh Visuals portfolio site.</p>
    </div>
    ";

    // Plain text alternative
    $plainBody = "NEW CONTACT FORM SUBMISSION\n";
    $plainBody .= "--------------------------------------\n";
    $plainBody .= "Name: " . $name . "\n";
    $plainBody .= "Email: " . $email . "\n";
    $plainBody .= "Subject: " . $emailSubject . "\n\n";
    $plainBody .= "Message:\n" . $message . "\n";

    $mail->Body    = $htmlBody;
    $mail->AltBody = $plainBody;

    $mail->send();
    echo json_encode(["success" => true, "message" => "Message transmitted successfully!"]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "Mailer Error: " . $mail->ErrorInfo]);
}
