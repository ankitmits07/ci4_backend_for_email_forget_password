<?php

use Config\Services;

if (!function_exists('checkThrottle')) {
    function checkThrottle(string $action, int $limit = 1, int $seconds = 60)
    {
        $throttler = Services::throttler();

        if ($throttler->check($action, $limit, $seconds) === false) {
            return service('response')
                ->setStatusCode(429)
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Too many requests. Please try again later.'
                ]);
        }

        return true;
    }
}
