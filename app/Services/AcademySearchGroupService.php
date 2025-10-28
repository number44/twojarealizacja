<?php

namespace App\Services;

class AcademySearchGroupService extends Service
{
    protected $table_name;

    public function __construct()
    {
        $this->table_name = "academy_search_group";
        parent::__construct($this->table_name);
    }
}