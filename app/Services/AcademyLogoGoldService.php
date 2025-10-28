<?php
namespace App\Services;
class AcademyLogoGoldService extends Service
{

    public function __construct()
    {
        parent::__construct("academy_logo_gold", ['academy_id', 'text', 'url', 'newTab', 'media_id', "id"]);
    }
}

