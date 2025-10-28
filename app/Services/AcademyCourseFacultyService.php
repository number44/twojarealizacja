<?php

namespace App\Services;

class AcademyCourseFacultyService extends Service
{
    protected $table_name;

    public function __construct()
    {
        $this->table_name = "academy_course_faculty";
        parent::__construct($this->table_name);
    }
}


