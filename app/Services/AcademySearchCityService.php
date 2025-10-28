<?php
namespace App\Services;
class AcademySearchCityService extends Service
{
    protected $table_name;

    public function __construct()
    {
        global $wpdb;
        $this->table_name = "academy_search_city";
        parent::__construct($this->table_name, ['id', 'name', 'slug', 'area_id']);
    }
}

