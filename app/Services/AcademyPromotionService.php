<?php
namespace App\Services;
class AcademyPromotionService extends Service
{
    protected $table_name;

    public function __construct()
    {
        global $wpdb;
        parent::__construct("academy_promotion");
    }
    public function getWhereWithMedia($where)
    {
        global $wpdb;
        try {
            $where_clause = '';
            $where_values = [];
            foreach ($where as $key => $value) {
                $where_clause .= ($where_clause ? ' AND ' : 'WHERE ') . $key . ' = %s';
                $where_values[] = $value;
            }
            $query = $wpdb->prepare("SELECT * FROM {$this->table_name} " . $where_clause, $where_values);
            $results = $wpdb->get_results($query);
            $results_with_media = [];

            foreach ($results as $result) {
                $media_id = $result->media_id;
                $result->media_src = "";
                if ($media_id) {
                    $media_src = wp_get_attachment_image_src($media_id, 'banner_lg')[0];
                    if ($media_src === false) {
                        error_log("Warning: Could not retrieve media source for ID: " . $media_id . " in table " . $this->table_name);
                    } else {
                        $result->media_src = $media_src;
                    }
                }
                $results_with_media[] = $result;
            }

            return $results_with_media;
        } catch (\Exception $e) {
            error_log("Error getting from " . $this->table_name . " with WHERE clause: " . $e->getMessage());
            return false;
        }
    }
    public function getWhereWithMedia2($where)
    {
        global $wpdb;
        try {
            $where_clause = '';
            $where_values = [];
            foreach ($where as $key => $value) {
                $where_clause .= ($where_clause ? ' AND ' : 'WHERE ') . $key . ' = %s';
                $where_values[] = $value;
            }
            $query = $wpdb->prepare("SELECT * FROM {$this->table_name} " . $where_clause, $where_values);
            $results = $wpdb->get_results($query);
            $results_with_media = [];
            foreach ($results as $result) {
                $media_id = $result['media_id'];
                $result['media_src'] = "";
                if ($media_id) {
                    $media_src = wp_get_attachment_image_src($media_id, 'banner_lg');
                    if ($media_src === false) {
                        error_log("Warning: Could not retrieve media source for ID: " . $media_id . " in table " . $this->table_name);
                    } else {
                        $result['media_src'] = $media_src;
                    }
                }
                $results_with_media[] = $result;
            }
            return $results_with_media;
        } catch (\Exception $e) {
            error_log("Error getting from " . $this->table_name . " with WHERE clause: " . $e->getMessage());
            return false;
        }
    }

}