<?php
namespace App\Controllers;

use App\Models\ContactModel;
use CodeIgniter\API\ResponseTrait;
use Config\Services;

class ContactController extends BaseController
{
    use ResponseTrait;

    public function send()
    {
        $rules = config('Validation')->contactUs;
        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $name = $this->request->getVar('name');
        $emailFrom = $this->request->getVar('email');
        $subject = $this->request->getVar('subject');
        $message = $this->request->getVar('message');

        // Save to DB
        $contactModel = new \App\Models\ContactModel();
        $contactModel->save([
            'name' => $name,
            'email' => $emailFrom,
            'subject' => $subject,
            'message' => $message
        ]);

        // Send email to admin (your Gmail)
        $mail = Services::email();
        $mail->setFrom(config('Email')->fromEmail, config('Email')->fromName);
        $mail->setTo(config('Email')->fromEmail); // send to your admin email or any recipients
        $mail->setSubject("Contact Us: " . $subject);
        $html = "<p><strong>Name:</strong> {$name}</p>
                 <p><strong>Email:</strong> {$emailFrom}</p>
                 <p><strong>Message:</strong></p>
                 <p>{$message}</p>";

        $mail->setMessage($html);

        if (! $mail->send()) {
            $dbg = $mail->printDebugger(['headers']);
            return $this->fail('Failed to send contact email: ' . json_encode($dbg));
        }

        return $this->respondCreated(['message' => 'Message sent successfully']);
    }
}
