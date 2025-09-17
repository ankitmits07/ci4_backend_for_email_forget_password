<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'test_user';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email', 'password', 'reset_token', 'reset_expires'];
    protected $useTimestamps = false;
}
