<?php
namespace App\Services;
class AcademySearchByCourseService extends Service
{
    protected $table_name;

    public function __construct()
    {
        $this->table_name = "academy_search_by_course";
        parent::__construct($this->table_name, []);
    }
}

