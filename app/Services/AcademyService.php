<?php
namespace App\Services;
class AcademyService extends Service
{
    protected $table_name;

    public function __construct()
    {
        global $wpdb;
        $this->table_name = "academy";
        parent::__construct($this->table_name, ["shortname", 'slug', 'city', 'academy_admin_id']);
    }
}

