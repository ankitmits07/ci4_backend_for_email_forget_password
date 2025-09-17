<?php
namespace Config;

use CodeIgniter\Config\BaseService;

class Services extends BaseService
{
    public static function email($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('email');
        }

        $config = config('Email');
        return new \CodeIgniter\Email\Email($config);
    }
}