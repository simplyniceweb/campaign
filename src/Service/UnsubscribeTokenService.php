<?php

namespace App\Service;

class  UnsubscribeTokenService
{
    public function __construct(
    ) {}

    public function generateUnsubscribeToken($subscriberId): string
    {
        $random = bin2hex(random_bytes(24));
        return $subscriberId . '_' . $random;
    }

    public function validateUnsubscribeToken($token) {
        if (strpos($token, '_') === false) {
            return false;
        }
        
        list($id, $random) = explode('_', $token, 2);
        
        if (!is_numeric($id) || !ctype_xdigit($random) || strlen($random) !== 48) {
            return false;
        }
        
        return (int)$id;
    }
}