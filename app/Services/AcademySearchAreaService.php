<?php
namespace App\Services;
class AcademySearchAreaService extends Service
{
    protected $table_name;

    public function __construct()
    {
        global $wpdb;
        $this->table_name = "academy_search_area";
        parent::__construct($this->table_name, ['id', 'name', 'slug']);
    }
}

