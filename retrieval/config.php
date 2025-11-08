<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'record_retrieval');
define('DB_USER', 'root'); 
define('DB_PASS', '');     

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
   
    error_log("Database connection failed: " . $e->getMessage());
    die(json_encode(['success' => false, 'message' => 'System maintenance in progress. Please try later.']));
}


define('ADMIN_USERNAME', 'adminpoly');
define('ADMIN_PASSWORD_HASH', password_hash('abia@poly2025', PASSWORD_DEFAULT)); // Password is 'abia@poly2025'


define('MAIL_HOST', 'smtp.gmail.com'); 
define('MAIL_USERNAME', 'abaprice.store@gmail.com'); 
define('MAIL_PASSWORD', 'gftbdfugawdjuofz');
define('MAIL_PORT', 465); 
define('MAIL_SENDER_NAME', 'Abia Poly Records Office');
define('MAIL_SENDER_EMAIL', 'abaprice.store@gmail.com');


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require_once '../PHPMailer/src/Exception.php';
require_once '../PHPMailer/src/PHPMailer.php';
require_once '../PHPMailer/src/SMTP.php';


function send_notification($recipient_email, $recipient_name, $ref, $status) {
    if (empty($recipient_email) || empty(MAIL_USERNAME)) { return false; }

    $mail = new PHPMailer(true); 
    try {
        // Server settings
        $mail->SMTPDebug = 0; // Set to 2 for debugging
        $mail->isSMTP();                          
        $mail->Host       = MAIL_HOST;            
        $mail->SMTPAuth   = true;                 
        $mail->Username   = MAIL_USERNAME;        
        $mail->Password   = MAIL_PASSWORD;        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;; 
        $mail->Port       = MAIL_PORT;            

        // Recipients
        $mail->setFrom(MAIL_SENDER_EMAIL, MAIL_SENDER_NAME);
        $mail->addAddress($recipient_email, $recipient_name); 

        // Content
        $mail->isHTML(true);                      
        $mail->Subject = "ACTION REQUIRED: Record Status Update - Ref: {$ref}";
        $status_display = strtoupper($status);

        $body = "
            <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
                <h2 style='color: #004d40;'>Abia State Polytechnic - Service Notification</h2>
                <p>Dear {$recipient_name},</p>
                <p>Your request (Reference: <strong>{$ref}</strong>) has been processed. The new status is:</p>
                <h3 style='color: #155724;'>{$status_display}</h3>
                <p>Your record is now **READY FOR COLLECTION** at the Records Office. Please proceed to collect it during working hours.</p>
                <p>Thank you.</p>
            </div>
        ";
        $mail->Body    = $body;
        $mail->AltBody = "Dear {$recipient_name}, Your request ({$ref}) status is now: {$status_display}. Ready for collection.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error ({$ref}): {$mail->ErrorInfo}");
        return false;
    }
}

// Session management for admin
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>