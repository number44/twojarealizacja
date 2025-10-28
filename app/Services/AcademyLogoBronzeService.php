<?php
namespace App\Services;
class AcademyLogoBronzeService extends Service
{

    public function __construct()
    {
        parent::__construct("academy_logo_bronze", ['academy_id', 'text', 'url', 'newTab', 'media_id', "id"]);
    }
}

