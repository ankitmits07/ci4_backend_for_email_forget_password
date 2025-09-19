<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Validation\StrictRules\CreditCardRules;
use CodeIgniter\Validation\StrictRules\FileRules;
use CodeIgniter\Validation\StrictRules\FormatRules;
use CodeIgniter\Validation\StrictRules\Rules;

class Validation extends BaseConfig
{
    public array $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
    ];

    public array $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

   
    public $signup = [
        'name' => [
            'rules'  => 'required|min_length[3]',
            'errors' => [
                'required'   => 'Please enter your name theeek haiiiiii.',
                'min_length' => 'Name must have at least 3 characters.'
            ]
        ],
        'email' => [
            'rules'  => 'required|valid_email|is_unique[test_user.email]',
            'errors' => [
                'required'    => 'Email is required.',
                'valid_email' => 'Please enter a valid email address.',
                'is_unique'   => 'This email is already registered.'
            ]
        ],
        'password' => [
            'rules'  => 'required|min_length[8]',
            'errors' => [
                'required'   => 'Password is required.',
                'min_length' => 'Password must be at least 8 characters long.'
            ]
        ]
    ];

   
    public $forgotPassword = [
        'email' => [
            'rules'  => 'required|valid_email',
            'errors' => [
                'required'    => 'Email is required to reset password.',
                'valid_email' => 'Please enter a valid email address.'
            ]
        ]
    ];


    public $updatePassword = [
        'email' => [
            'rules'  => 'required|valid_email',
            'errors' => [
                'required'    => 'Email is required.',
                'valid_email' => 'Please enter a valid email address.'
            ]
        ],
        'currentPassword' => [
            'rules'  => 'required|min_length[8]',
            'errors' => [
                'required'   => 'Current password is required.',
                'min_length' => 'Current password must be at least 8 characters.'
            ]
        ],
        'newPassword' => [
            'rules'  => 'required|min_length[8]|differs[currentPassword]',
            'errors' => [
                'required'   => 'New password is required.',
                'min_length' => 'New password must be at least 8 characters.',
                'differs'    => 'New password must be different from current password.'
            ]
        ]
    ];

    public $contactUs = [
        'name' => [
            'rules'  => 'required|min_length[2]',
            'errors' => [
                'required'   => 'Please enter your name.',
                'min_length' => 'Name must be at least 2 characters long.'
            ]
        ],
        'subject' => [
            'rules'  => 'required|min_length[3]',
            'errors' => [
                'required'   => 'Please enter a subject.',
                'min_length' => 'Subject must be at least 3 characters long.'
            ]
        ],
        'gmail' => [
            'rules'  => 'required|valid_email',
            'errors' => [
                'required'    => 'Please enter your email.',
                'valid_email' => 'Enter a valid Gmail address.'
            ]
        ],
        'message' => [
            'rules'  => 'required|min_length[5]',
            'errors' => [
                'required'   => 'Message is required.',
                'min_length' => 'Message must be at least 5 characters long.'
            ]
        ]
    ];

   
    public $resetPassword = [
        'token' => [
            'rules'  => 'required',
            'errors' => [
                'required' => 'Reset token is required.'
            ]
        ],
        'newPassword' => [
            'rules'  => 'required|min_length[8]',
            'errors' => [
                'required'   => 'New password is required.',
                'min_length' => 'New password must be at least 8 characters.'
            ]
        ]
    ];
}
