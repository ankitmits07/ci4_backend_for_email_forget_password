<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #007bff; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
        .footer { background: #333; color: white; padding: 15px; text-align: center; border-radius: 0 0 5px 5px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📧 <?= esc($emailData['subject']) ?></h2>
        </div>
        
        <div class="content">
            <p>Hello,</p>
            
            <p><?= nl2br(esc($emailData['message'])) ?></p>
            
            <p>Best regards,<br>
            <?= esc($emailData['name']) ?><br>
            <?= esc($emailData['to_email']) ?></p>
        </div>
        
        <div class="footer">
            <p>This email was sent from our website contact system.</p>
            <p>© <?= date('Y') ?> Your Company. All rights reserved.</p>
        </div>
    </div>
</body>
</html>