<?php
namespace App\Services;
class AcademySearchByJobService extends Service
{
    protected $table_name;

    public function __construct()
    {
        $this->table_name = "academy_search_by_job";
        parent::__construct($this->table_name, []);
    }
}

