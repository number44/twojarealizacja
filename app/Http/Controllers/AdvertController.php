<?php
namespace App\Http\Controllers;
use App\Services\Service;
use WP_Error;

class AdvertController extends Controller
{
    private $service;
    public function __construct()
    {
        $this->service = new Service('academy_advert');
        parent::__construct('academy_advert');
    }

    public function index($request)
    {
        global $wpdb;
        $place_id = $request->get_param('place_id');

        if (empty($place_id)) {
            return parent::index($request);
        }
        if (!is_numeric($place_id)) {
            return new WP_Error('not_found', 'Resource not found.', ['status' => 404]);
        }
        $wpdb->query("START TRANSACTION");
        $getAll = $this->service->getWhere(['place_id' => $place_id]);
        if ($getAll == false) {
            $wpdb->query("ROLLBACK");
            return new WP_Error('not_found', 'Resource not found.', ['status' => 404]);
        }
        $wpdb->query("COMMIT");
        return rest_ensure_response([
            "code" => 200,
            "message" => 'Success',
            "data" => [
                "records" => $getAll,
                "place_id" => $place_id
            ]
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
        $create = $this->service->createWithHtml($parameters);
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
        $update = $this->service->updateWithHtml($id, $parameters);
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

}