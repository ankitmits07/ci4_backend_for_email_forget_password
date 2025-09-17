<?php
use Config\Email;

if (!function_exists('send_contact_email')) {
    function send_contact_email($contactData)
    {
        $emailConfig = new Email();
        $email = \Config\Services::email();
        
      
        $email->initialize([
            'protocol' => $emailConfig->protocol,
            'SMTPHost' => $emailConfig->SMTPHost,
            'SMTPUser' => $emailConfig->SMTPUser,
            'SMTPPass' => $emailConfig->SMTPPass,
            'SMTPPort' => $emailConfig->SMTPPort,
            'SMTPCrypto' => $emailConfig->SMTPCrypto,
            'mailType' => $emailConfig->mailType,
            'charset' => $emailConfig->charset
        ]);

        $email->setFrom($emailConfig->fromEmail, $emailConfig->fromName);
        $email->setTo($emailConfig->adminEmail);
        $email->setCC($contactData['email']);
        $email->setSubject('New Contact Form Submission - ' . date('Y-m-d H:i:s'));
        
        // Load email template
        $message = view('emails/contact_template', ['contact' => $contactData]);
        $email->setMessage($message);

        if ($email->send()) {
            log_message('info', 'Contact email sent to: ' . $contactData['email']);
            return true;
        } else {
            log_message('error', 'Email failed to send: ' . $email->printDebugger([]));
            return false;
        }
    }
}

// NEW: Function for custom email sending
if (!function_exists('send_custom_email')) {
    function send_custom_email($emailData)
    {
        $emailConfig = new Email();
        $email = \Config\Services::email();
        
        // Configure email
        $email->initialize([
            'protocol' => $emailConfig->protocol,
            'SMTPHost' => $emailConfig->SMTPHost,
            'SMTPUser' => $emailConfig->SMTPUser,
            'SMTPPass' => $emailConfig->SMTPPass,
            'SMTPPort' => $emailConfig->SMTPPort,
            'SMTPCrypto' => $emailConfig->SMTPCrypto,
            'mailType' => $emailConfig->mailType,
            'charset' => $emailConfig->charset
        ]);

        $email->setFrom($emailConfig->fromEmail, $emailConfig->fromName);
        $email->setTo($emailData['to_email']);
        $email->setSubject($emailData['subject']);
        
        $message = view('emails/custom_email_template', ['emailData' => $emailData]);
        $email->setMessage($message);

        if ($email->send()) {
            log_message('info', 'Custom email sent to: ' . $emailData['to_email']);
            return true;
        } else {
            log_message('error', 'Custom email failed to send: ' . $email->printDebugger([]));
            return false;
        }
    }
}