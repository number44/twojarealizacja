<?php
namespace App\Services;
class AcademyCourseService extends Service
{
    protected $table_name;

    public function __construct()
    {
        $this->table_name = "academy_course";
        parent::__construct($this->table_name);
    }
}