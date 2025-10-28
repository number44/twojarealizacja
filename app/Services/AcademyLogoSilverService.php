<?php
namespace App\Services;
class AcademyLogoSilverService extends Service
{

    public function __construct()
    {
        parent::__construct("academy_logo_silver", ['academy_id', 'text', 'url', 'newTab', 'media_id', "id"]);
    }
}

