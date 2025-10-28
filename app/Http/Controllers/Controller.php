<?php
namespace App\Http\Controllers;

use App\Services\Service;
use WP_Error;

class Controller
{
    private $table_name;
    private $service;
    public function __construct($table_name)
    {
        $this->table_name = $table_name;
        $this->service = new Service($table_name);
    }
    public function index($request)
    {

        global $wpdb;

        // 1. Get and sanitize parameters
        // The where array is passed as a JSON string in a query parameter, 
        // or just use the request's query parameters directly for key/value pairs.
        // For RESTful APIs, using $request->get_query_params() is often the most generic approach.

        $page = $request->get_param('page') ? absint($request->get_param('page')) : 1;
        $per_page = $request->get_param('per_page') ? absint($request->get_param('per_page')) : 500;

        // Remove known pagination/ordering params to leave only potential WHERE filters
        $query_params = $request->get_query_params();
        unset($query_params['page'], $query_params['per_page'], $query_params['order_by'], $query_params['order']);

        // Use the remaining query parameters directly as the WHERE clause.
        // E.g., ?status=published&user_id=5 will result in $where = ['status' => 'published', 'user_id' => 5]
        $where = $query_params;

        // Ensure per_page is reasonable (e.g., max 100)
        $per_page = min($per_page, 500);

        // Optional: Get order parameters (if you want to allow dynamic ordering)
        $order_by = $request->get_param('order_by') ? sanitize_text_field($request->get_param('order_by')) : 'id';
        $order = $request->get_param('order') ? sanitize_text_field($request->get_param('order')) : 'DESC';
        $order_params = ['order_by' => $order_by, 'order' => $order];


        // 2. Execute with pagination and transaction
        $wpdb->query("START TRANSACTION");

        // Use getPaginated with the dynamically built $where array and order params
        $results = $this->service->getPaginated(
            $page,
            $per_page,
            $where,
            $order_params['order_by'],
            $order_params['order']
        );

        if ($results === false || is_wp_error($results)) {
            $wpdb->query("ROLLBACK");
            // Check for WP_Error specifically returned from getPaginated (e.g. invalid columns)
            if (is_wp_error($results)) {
                return $results;
            }
            return new WP_Error('db_fetch_error', 'Failed to retrieve resources.', ['status' => 500]);
        }

        $wpdb->query("COMMIT");

        // 3. Return results
        return rest_ensure_response([
            "code" => 200,
            "message" => 'Success',
            "data" => $results
        ]);

    }

    public function updateMany($request)
    {
        global $wpdb;


        // Data to update for all selected records
        $update_data = $request->get_json_params();
        if (empty($update_data)) {
            return new WP_Error('no_data', 'No data provided for mass update.', ['status' => 400]);
        }

        // Get WHERE clause parameters from query params
        $where = $request->get_query_params();
        // Remove common non-WHERE params to get a cleaner filter array
        unset($where['page'], $where['per_page'], $where['order_by'], $where['order']);

        if (empty($where)) {
            return new WP_Error('no_where', 'No WHERE clause provided for mass update. Refusing to update all records.', ['status' => 400]);
        }

        $wpdb->query("START TRANSACTION");

        // Use the service's updateWhere method
        $update_result = $this->service->updateWhere($where, $update_data);

        // wpdb->update returns the number of affected rows, or false on error.
        if ($update_result === false) {
            $wpdb->query("ROLLBACK");
            return new WP_Error('db_update_many_error', 'Failed to update resources.', ['status' => 500]);
        }

        $wpdb->query("COMMIT");

        // $update_result contains the number of updated rows
        return rest_ensure_response([
            "code" => 200,
            "message" => 'Updated multiple records',
            "data" => ['updated_count' => $update_result],
        ]);
    }


    public function show($request)
    {
        global $wpdb;
        $id = $request->get_param('id');
        if (!is_numeric($id)) {
            return new WP_Error('not_found', 'Resource not found.', ['status' => 404]);
        }
        $wpdb->query("START TRANSACTION");
        $getOne = $this->service->getById($id);
        if ($getOne == false) {
            $wpdb->query("ROLLBACK");
            return new WP_Error('not_found', 'The requested resource does not exist.', ['status' => 404]);
        }
        $wpdb->query("COMMIT");
        return rest_ensure_response([
            "code" => 200,
            "message" => 'Success',
            "data" => $getOne
        ]);
    }
    public function store($request)
    {
        global $wpdb;
        $parameters = $request->get_json_params();
        if (empty($parameters)) {
            return new WP_Error('no_data', 'No data provided for creation.', ['status' => 400]);
        }
        $wpdb->query("START TRANSACTION");
        $create = $this->service->create($parameters);
        if ($create == false) {
            $wpdb->query("ROLLBACK");
            return new WP_Error('db_create_error', 'Failed to create resource.', ['status' => 500]);
        }
        $wpdb->query("COMMIT");
        return rest_ensure_response([
            "code" => 201,
            "message" => 'Created',
            "data" => $create
        ]);
    }
    public function update($request)
    {
        global $wpdb;
        $id = $request->get_param('id');
        if (!is_numeric($id)) {
            return new WP_Error('db_update_error', 'Failed to update resource.', ['status' => 500]);
        }
        $parameters = $request->get_json_params();
        if (empty($parameters)) {
            return new WP_Error('no_data', 'No data provided for update.', ['status' => 400]);
        }
        $wpdb->query("START TRANSACTION");
        $update = $this->service->update($id, $parameters);
        if ($update == false) {
            $wpdb->query("ROLLBACK");
            return new WP_Error('db_update_error', 'Failed to update resource.', ['status' => 500]);
        }

        $wpdb->query("COMMIT");
        return rest_ensure_response([
            "code" => 200,
            "message" => 'Updated',
            "data" => $update,
        ]);
    }
    public function destroy($request)
    {
        global $wpdb;
        $id = $request->get_param('id');
        if (!is_numeric($id)) {
            return new WP_Error('db_delete_error', 'Failed to delete resource.', ['status' => 500]);
        }
        $wpdb->query("START TRANSACTION");
        $delete = $this->service->delete($id);
        if ($delete == false) {
            $wpdb->query("ROLLBACK");
            return new WP_Error('db_delete_error', 'Failed to delete resource.', ['status' => 500]);
        }
        $wpdb->query("COMMIT");
        return rest_ensure_response([
            "code" => 200,
            "message" => 'Deleted',
            "data" => $delete
        ]);

    }
    // New function to delete multiple records
    public function deleteMany($request)
    {
        global $wpdb;

        // Get WHERE clause parameters from query params
        $where = $request->get_query_params();
        // Remove common non-WHERE params to get a cleaner filter array
        unset($where['page'], $where['per_page'], $where['order_by'], $where['order']);

        if (empty($where)) {
            return new WP_Error('no_where', 'No WHERE clause provided for mass deletion. Refusing to delete all records.', ['status' => 400]);
        }

        // Optionally count records before deletion for the response
        $count_to_delete = $this->service->countWhere($where);

        if ($count_to_delete === false) {
            return new WP_Error('db_delete_many_error', 'Failed to count resources for deletion.', ['status' => 500]);
        }

        if ($count_to_delete === 0) {
            return rest_ensure_response([
                "code" => 200,
                "message" => 'No records matched the criteria for deletion.',
                "data" => ['deleted_count' => 0]
            ]);
        }

        $wpdb->query("START TRANSACTION");

        // Use the service's deleteWhere method
        // deleteWhere returns true on success, false on failure
        $delete_result = $this->service->deleteWhere($where);

        if ($delete_result === false) {
            $wpdb->query("ROLLBACK");
            return new WP_Error('db_delete_many_error', 'Failed to delete resources.', ['status' => 500]);
        }

        $wpdb->query("COMMIT");

        // Return the number of records that were intended to be deleted (pre-count)
        return rest_ensure_response([
            "code" => 200,
            "message" => 'Deleted multiple records',
            "data" => ['deleted_count' => $count_to_delete]
        ]);
    }
}