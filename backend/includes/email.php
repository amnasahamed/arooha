<?php
/**
 * Email Handler for Plesk
 * Supports both PHP mail() and SMTP
 */

class EmailHandler {
    private $config;

    public function __construct() {
        $this->config = require BASE_PATH . '/config/email.php';
    }

    /**
     * Send email
     */
    public function send($to, $subject, $body, $fromEmail = null, $fromName = null) {
        $fromEmail = $fromEmail ?? $this->config['smtp']['from_email'];
        $fromName = $fromName ?? $this->config['smtp']['from_name'];

        if ($this->config['method'] === 'smtp') {
            return $this->sendSMTP($to, $subject, $body, $fromEmail, $fromName);
        } else {
            return $this->sendMail($to, $subject, $body, $fromEmail, $fromName);
        }
    }

    /**
     * Send via SMTP
     */
    private function sendSMTP($to, $subject, $body, $fromEmail, $fromName) {
        $smtp = $this->config['smtp'];

        // Create socket connection
        $socket = fsockopen($smtp['host'], $smtp['port'], $errno, $errstr, 30);
        if (!$socket) {
            error_log("SMTP Error: $errstr ($errno)");
            return false;
        }

        // Read server response
        $this->readResponse($socket);

        // EHLO
        fputs($socket, "EHLO " . $smtp['host'] . "\r\n");
        $this->readResponse($socket);

        // Start TLS if enabled
        if ($smtp['encryption'] === 'tls') {
            fputs($socket, "STARTTLS\r\n");
            $this->readResponse($socket);
            stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            fputs($socket, "EHLO " . $smtp['host'] . "\r\n");
            $this->readResponse($socket);
        }

        // Authenticate
        fputs($socket, "AUTH LOGIN\r\n");
        $this->readResponse($socket);
        fputs($socket, base64_encode($smtp['username']) . "\r\n");
        $this->readResponse($socket);
        fputs($socket, base64_encode($smtp['password']) . "\r\n");
        $this->readResponse($socket);

        // Send email
        fputs($socket, "MAIL FROM: <{$fromEmail}>\r\n");
        $this->readResponse($socket);
        fputs($socket, "RCPT TO: <{$to}>\r\n");
        $this->readResponse($socket);
        fputs($socket, "DATA\r\n");
        $this->readResponse($socket);

        // Email headers and body
        $headers = "From: {$fromName} <{$fromEmail}>\r\n";
        $headers .= "Reply-To: {$fromEmail}\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

        $message = "Subject: {$subject}\r\n";
        $message .= $headers . "\r\n";
        $message .= $body . "\r\n.\r\n";

        fputs($socket, $message);
        $this->readResponse($socket);

        // Quit
        fputs($socket, "QUIT\r\n");
        $this->readResponse($socket);
        fclose($socket);

        return true;
    }

    /**
     * Send via PHP mail()
     */
    private function sendMail($to, $subject, $body, $fromEmail, $fromName) {
        $headers = "From: {$fromName} <{$fromEmail}>\r\n";
        $headers .= "Reply-To: {$fromEmail}\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

        return mail($to, $subject, $body, $headers);
    }

    /**
     * Read SMTP response
     */
    private function readResponse($socket) {
        $response = '';
        while ($line = fgets($socket, 515)) {
            $response .= $line;
            if (substr($line, 3, 1) == ' ') break;
        }
        return $response;
    }

    /**
     * Send contact form notification
     */
    public function sendContactNotification($data) {
        $to = $this->config['notifications']['contact_form'];
        $subject = "New Contact Form Submission - " . SITE_NAME;

        $body = "
        <html>
        <body style='font-family: Arial, sans-serif;'>
            <h2>New Contact Form Submission</h2>
            <table style='width: 100%; border-collapse: collapse;'>
                <tr>
                    <td style='padding: 10px; background: #f5f5f5;'><strong>Name:</strong></td>
                    <td style='padding: 10px;'>{$data['first_name']} {$data['last_name']}</td>
                </tr>
                <tr>
                    <td style='padding: 10px; background: #f5f5f5;'><strong>Email:</strong></td>
                    <td style='padding: 10px;'>{$data['email']}</td>
                </tr>
                <tr>
                    <td style='padding: 10px; background: #f5f5f5;'><strong>Phone:</strong></td>
                    <td style='padding: 10px;'>{$data['phone']}</td>
                </tr>
                <tr>
                    <td style='padding: 10px; background: #f5f5f5;'><strong>Message:</strong></td>
                    <td style='padding: 10px;'>{$data['comments']}</td>
                </tr>
                <tr>
                    <td style='padding: 10px; background: #f5f5f5;'><strong>Submitted:</strong></td>
                    <td style='padding: 10px;'>" . date('Y-m-d H:i:s') . "</td>
                </tr>
            </table>
        </body>
        </html>
        ";

        return $this->send($to, $subject, $body);
    }

    /**
     * Send newsletter confirmation
     */
    public function sendNewsletterConfirmation($email) {
        $subject = "Welcome to " . SITE_NAME . " Newsletter";

        $body = "
        <html>
        <body style='font-family: Arial, sans-serif;'>
            <h2>Thank you for subscribing!</h2>
            <p>You've successfully subscribed to our newsletter at " . SITE_NAME . ".</p>
            <p>You'll receive updates about our latest travel packages, offers, and news.</p>
            <br>
            <p>Best regards,<br>The Arooha Leisure Team</p>
        </body>
        </html>
        ";

        return $this->send($email, $subject, $body);
    }
}

// Helper function
function sendEmail($to, $subject, $body) {
    $emailHandler = new EmailHandler();
    return $emailHandler->send($to, $subject, $body);
}
