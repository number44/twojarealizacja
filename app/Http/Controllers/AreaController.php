<?php
namespace App\Http\Controllers;

use WP_REST_Response;
class AreaController
{
    public function __construct()
    {
    }
    public static function index($request)
    {
        global $wpdb;
        $area_table = $wpdb->prefix . 'academy_search_area';
        $city_table = $wpdb->prefix . 'academy_search_city';
        $query = "
    SELECT 
    a.id AS area_id, 
    a.name AS area_name,
        a.slug AS area_slug,
        c.id AS city_id,
        c.name AS city_name,
        c.slug AS city_slug
    FROM $area_table AS a
    LEFT JOIN $city_table AS c ON c.area_id = a.id
    ORDER BY a.name ASC, c.name ASC
    ";

        $results = $wpdb->get_results($query);
        // Process results to return a structured response
        $data = [];
        $area_map = []; // To map area_id to index in $data array

        foreach ($results as $row) {
            if (!isset($area_map[$row->area_id])) {
                $area_map[$row->area_id] = count($data);
                $data[] = [
                    'id' => $row->area_id,
                    'name' => $row->area_name,
                    'slug' => $row->area_slug,
                    'cities' => [],
                ];
            }
            if ($row->city_id) {
                $data[$area_map[$row->area_id]]['cities'][] = [
                    'id' => $row->city_id,
                    'name' => $row->city_name,
                    'slug' => $row->city_slug,
                ];
            }
        }

        return rest_ensure_response($data);
    }

    public static function index2()
    {
        global $wpdb;
        $area_table = $wpdb->prefix . 'academy_search_area';
        $city_table = $wpdb->prefix . 'academy_search_city';
        $query = "
        SELECT 
        a.id AS area_id, 
        a.name AS area_name,
            a.slug AS area_slug,
            c.id AS city_id,
            c.name AS city_name,
            c.slug AS city_slug
        FROM $area_table AS a
        LEFT JOIN $city_table AS c ON c.area_id = a.id
        ORDER BY a.name ASC, c.name ASC
        ";
        $results = $wpdb->get_results($query);
        // Process results to return a structured response
        $data = [];
        foreach ($results as $row) {
            if (!isset($data[$row->area_id])) {
                $data[$row->area_id] = [
                    'id' => $row->area_id,
                    'name' => $row->area_name,
                    'slug' => $row->area_slug,
                    'cities' => [],
                ];
            }
            if ($row->city_id) {
                $data[$row->area_id]['cities'][] = [
                    'id' => $row->city_id,
                    'name' => $row->city_name,
                    'slug' => $row->city_slug,
                ];
            }
        }

        return rest_ensure_response([
            'data' => $data,
            'message' => 'Records fetched successfully.',
            'status' => 200
        ]);
    }

    public static function show($request)
    {
        $id = $request->get_param('id');
        global $wpdb;

        // Define table names
        $area_table = $wpdb->prefix . 'academy_search_area';
        $city_table = $wpdb->prefix . 'academy_search_city';

        // Query to get the area and all its related cities
        $query = "
            SELECT 
                a.id AS area_id, 
                a.name AS area_name,
                a.slug AS area_slug,
                c.id AS city_id,
                c.name AS city_name,
                c.slug AS city_slug
            FROM $area_table AS a
            LEFT JOIN $city_table AS c ON a.id = c.area_id
            WHERE a.id = %d
            ORDER BY c.name ASC
        ";

        // Prepare and execute the query
        $prepared_query = $wpdb->prepare($query, $id);
        $results = $wpdb->get_results($prepared_query);

        if (empty($results)) {
            return rest_ensure_response([
                'message' => 'Record not found.',
                'status' => 404
            ]);
        }

        // Prepare the response data
        $data = [
            'id' => $results[0]->area_id,
            'name' => $results[0]->area_name,
            'slug' => $results[0]->area_slug,
            'cities' => [],
        ];

        foreach ($results as $row) {
            if ($row->city_id) {
                $data['cities'][] = [
                    'id' => $row->city_id,
                    'name' => $row->city_name,
                    'slug' => $row->city_slug,
                ];
            }
        }

        // Return the response
        return rest_ensure_response($data);
    }



    public static function store($request)
    {
        global $wpdb;
        $parameters = $request->get_json_params();
        if ($parameters['name'] == null) {
            return rest_ensure_response(["Error" => "name is required"]);
        }

        $table_name = $wpdb->prefix . 'academy_search_area';
        $result = $wpdb->insert($table_name, $parameters);
        if ($result) {
            $id = $wpdb->insert_id;
            $created_object = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM $table_name WHERE id = %d",
                $id
            ), ARRAY_A);

            return new WP_REST_Response($created_object, 201);
        } else {


            return new WP_REST_Response(
                [
                    'message' => 'Error creating record: ' . $wpdb->last_error,
                    'status' => 500
                ],
                500
            );
        }
    }
    public static function update($request)
    {
        global $wpdb;

        // Get the ID from the request
        $id = $request->get_param('id');
        if (!$id) {
            return new WP_REST_Response([
                'message' => 'ID is required.',
                'status' => 400
            ], 400);
        }

        // Define the table name
        $table_name = $wpdb->prefix . 'academy_search_area';

        // Get JSON parameters from the request
        $params = $request->get_json_params();
        if (empty($params)) {
            return new WP_REST_Response([
                'message' => 'No data provided for update.',
                'status' => 400
            ], 400);
        }
        $update_data = [
            'name' => $params['name'],  // Assuming 'name' is a column in the table
            'slug' => $params['slug']   // Assuming 'slug' is a column in the table
        ];
        $updated_data = $request->get_json_params();

        $result = $wpdb->update($table_name, $update_data, ['id' => $id]);
        if ($result !== false) {
            if ($result === 0) { // No rows updated
                return new WP_REST_Response([
                    'message' => 'No changes made.',
                    'status' => 200
                ], 200);
            }

            return new WP_REST_Response($updated_data, 200);
        } else {

            return new WP_REST_Response(
                [
                    'message' => 'Error updating record: ' . $wpdb->last_error,
                    'status' => 500
                ],
                500
            );
        }
    }
    public static function destroy($request)
    {
        $id = $request->get_param('id');
        global $wpdb;
        $table_name = $wpdb->prefix . 'academy_search_area';
        $result = $wpdb->delete($table_name, array('id' => $id));
        if ($result) {
            return new WP_REST_Response($result, 200);
        } else {

            return new WP_REST_Response(
                [
                    'message' => 'Error deleting record: ' . $wpdb->last_error,
                    'status' => 500
                ],
                500
            );
        }
    }
    public static function search($search)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'academy_search_area';
        $r = $wpdb->get_results("SELECT * FROM $table_name WHERE name LIKE '%$search%'");
        return rest_ensure_response($r);
    }
}



