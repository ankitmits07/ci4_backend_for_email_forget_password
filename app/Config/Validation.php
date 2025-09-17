<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Validation\StrictRules\CreditCardRules;
use CodeIgniter\Validation\StrictRules\FileRules;
use CodeIgniter\Validation\StrictRules\FormatRules;
use CodeIgniter\Validation\StrictRules\Rules;

class Validation extends BaseConfig
{
    // --------------------------------------------------------------------
    // Setup
    // --------------------------------------------------------------------

    /**
     * Stores the classes that contain the
     * rules that are available.
     *
     * @var list<string>
     */
    public array $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
    ];

    /**
     * Specifies the views that are used to display the
     * errors.
     *
     * @var array<string, string>
     */
    public array $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

    // --------------------------------------------------------------------
    // Rules
    // --------------------------------------------------------------------



    public $signup = [
        'name'     => 'required|min_length[3]',
        'email'    => 'required|valid_email|is_unique[test_user.email]',
        'password' => 'required|min_length[8]'
    ];

    public $forgotPassword = [
        'email' => 'required|valid_email'
    ];

    public $updatePassword = [
        'email'           => 'required|valid_email',
        'currentPassword' => 'required|min_length[8]',
        'newPassword'     => 'required|min_length[8]|differs[currentPassword]'
    ];
    public $contactUs = [
    'name'    => 'required|min_length[2]',
    'email'   => 'required|valid_email',
    'subject' => 'required|min_length[3]',
    'message' => 'required|min_length[5]'
];
public $resetPassword = [
    'token' => 'required',
    'newPassword' => 'required|min_length[8]|differs[currentPassword]' 
];

}