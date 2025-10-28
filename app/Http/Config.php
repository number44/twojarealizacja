<?php
namespace App\Http;

class Config
{
    public static function get(string $key)
    {
        $resp = "";
        switch ($key) {
            case 'route_namespace':
                $resp = 'studiowac/v1';
                break;
            default:
                $resp = "";
        }
        return $resp;
    }
}