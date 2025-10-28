<?php
namespace App\Services;
class OldAcademySlugService extends Service
{
    protected $table_name;

    public function __construct()
    {
        global $wpdb;
        $this->table_name = $wpdb->prefix . "old_academy_slug";
        parent::__construct($this->table_name);
    }
}