<?php

namespace App\Services;

class AcademyDetailsTabService extends Service
{
    protected $table_name;

    public function __construct()
    {
        $this->table_name = "academy_details_tab";
        parent::__construct($this->table_name);
    }
}