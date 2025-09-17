<?php
namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public $fromEmail  = 'youremail@gmail.com';
    public $fromName   = 'Your App';
    public $recipients = '';

    public $protocol = 'smtp';
    public $SMTPHost = 'smtp.gmail.com';
    public $SMTPUser = 'anirudhubitech@gmail.com';
    public $SMTPPass = 'owfo ysuu qjxi xfwn'; 
    public $SMTPPort = 587;
    public $SMTPCrypto = 'tls';

    public $mailType = 'html';
    public $newline = "\r\n";
    public $crlf    = "\r\n";
}
