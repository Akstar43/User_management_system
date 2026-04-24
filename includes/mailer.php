<?php
/**
 * AfriTech Solutions Ltd - Mailer Wrapper
 * Integrated with PHPMailer
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Note: Ensure PHPMailer files are in the 'vendor/phpmailer' directory
require dirname(__DIR__) . '/vendor/phpmailer/src/Exception.php';
require dirname(__DIR__) . '/vendor/phpmailer/src/PHPMailer.php';
require dirname(__DIR__) . '/vendor/phpmailer/src/SMTP.php';

require_once 'config.php';

function send2FACode($email, $code) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->Timeout    = 7; // Timeout in seconds
        $mail->SMTPConnectTimeout = 7; // Connection timeout in seconds

        // Recipients
        $mail->setFrom(SMTP_USER, 'AfriTech Solutions');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your AfriTech 2FA Verification Code';
        
        // Premium looking email body
        $mail->Body    = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                <h2 style='color: #0d6efd;'>AfriTech Solutions Ltd</h2>
                <p>Hello,</p>
                <p>Your verification code for the User Management System is:</p>
                <div style='background: #f8f9fa; padding: 15px; text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 5px; color: #333;'>
                    $code
                </div>
                <p>This code will expire in 10 minutes.</p>
                <p>If you did not request this code, please ignore this email.</p>
                <hr>
                <p style='font-size: 12px; color: #666;'>&copy; 2026 AfriTech Solutions Ltd - Secure Management Portal</p>
            </div>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // In a production app, log this error
        return false;
    }
}
?>
