<?php

if (!function_exists('recaptcha_verify')) {
    function recaptcha_verify($token) {
        $secretKey = env('RECAPTCHA_SECRET_KEY');
        $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$token}");
        $responseKeys = json_decode($response, true);
        
        return $responseKeys['success'] ?? false;
    }
}

if (!function_exists('recaptcha_script')) {
    function recaptcha_script($version = 'v2') {
        $siteKey = env('RECAPTCHA_SITE_KEY');
        
        if ($version === 'v3') {
            return "<script src='https://www.google.com/recaptcha/api.js?render={$siteKey}'></script>";
        } else {
            return "<script src='https://www.google.com/recaptcha/api.js' async defer></script>";
        }
    }
}