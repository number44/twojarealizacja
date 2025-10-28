<?php

namespace App\Services;

class AreaService extends Service
{
    protected $table_name;
    private $area_table;
    private $city_table;
    public function __construct()
    {
        global $wpdb;
        $this->table_name = $wpdb->prefix . "academy";
        $this->area_table = $wpdb->prefix . 'academy_search_area';
        $this->city_table = $wpdb->prefix . 'academy_search_city';

        parent::__construct("academy");
    }
    public function getAreaWithCitiesBySlug($slug)
    {

        global $wpdb;
        try {
            // Query to get the area and all its related cities
            $query = "
                SELECT 
                    a.id AS area_id, 
                    a.name AS area_name,
                    a.slug AS area_slug,
                    c.id AS city_id,
                    c.name AS city_name,
                    c.slug AS city_slug
                FROM $this->area_table AS a
                LEFT JOIN $this->city_table AS c ON a.id = c.area_id
                WHERE a.slug = %s
                ORDER BY c.name ASC
            ";

            // Prepare and execute the query
            $prepared_query = $wpdb->prepare($query, $slug);
            $results = $wpdb->get_results($prepared_query);
            return $results;
        } catch (\Exception $e) {
            error_log("Error getting all records from " . $this->area_table . ": " . $e->getMessage());
            return false;
        }


    }
    public function getAllAreasWithCities()
    {
        global $wpdb;

        try {
            $query = "
            SELECT 
                a.id AS area_id, 
                a.name AS area_name,
                a.slug AS area_slug,
                c.id AS city_id,
                c.name AS city_name,
                c.slug AS city_slug
            FROM $this->area_table AS a
            LEFT JOIN $this->city_table AS c ON c.area_id = a.id
            ORDER BY a.name ASC, c.name ASC
            ";

            $results = $wpdb->get_results($query);
            if (!$results) {
                return []; // Return empty array if no results
            }
            $areas = [];
            foreach ($results as $row) {
                if (!isset($areas[$row->area_id])) {
                    $areas[$row->area_id] = [
                        'area_id' => $row->area_id,
                        'area_name' => $row->area_name,
                        'area_slug' => $row->area_slug,
                        'cities' => [],
                    ];
                }
                if ($row->city_id) { // Check if city exists
                    $areas[$row->area_id]['cities'][] = [
                        'city_id' => $row->city_id,
                        'city_name' => $row->city_name,
                        'city_slug' => $row->city_slug,
                    ];
                }
            }
            return array_values($areas);
        } catch (\Exception $e) {
            error_log("Error getting all records from " . $this->area_table . ": " . $e->getMessage());
            return false;
        }
    }
    public function getByAdminId($admin_id)
    {
        global $wpdb;
        try {
            return $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->table_name} WHERE academy_admin_id = %d", $admin_id));
        } catch (\Exception $e) {
            error_log("Error getting " . $this->table_name . " by ID: " . $e->getMessage());
            return false;
        }
    }
    public function search($search)
    {
        global $wpdb;
        try {
            return $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM {$this->table_name} WHERE 
                 academy_longname LIKE %s",
                '%' . $wpdb->esc_like($search) . '%',
            ));
        } catch (\Exception $e) {
            error_log("Error searching promotions: " . $e->getMessage());
            return false;
        }
    }
}