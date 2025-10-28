<?php
namespace App\Services;
class AcademySearchByEmptyService extends Service
{
    protected $table_name;

    public function __construct()
    {
        $this->table_name = "academy_search_by_empty";
        parent::__construct($this->table_name, []);
    }
}

