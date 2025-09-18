<?php

use Config\Services;
use CodeIgniter\API\ResponseTrait;


if (!function_exists('checkThrottle')) {
    function checkThrottle(string $action, int $limit = 3, int $seconds = 60)
    {
        $throttler = Services::throttler();
        if ($throttler->check($action, $limit, $seconds) === false) {
            return service('response')
                ->setStatusCode(429)
                ->setJSON(['status' => 'error', 'message' => 'Too many requests. Please try again later.']);
        }
        return true;
    }
}
