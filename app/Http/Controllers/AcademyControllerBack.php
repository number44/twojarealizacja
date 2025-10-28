<?php
namespace App\Http\Controllers;

use App\Services\AcademyService;
use App\Services\AcademyDetailsService;
use App\Services\AcademyCardService;
use App\Services\AcademySearchAreaService;
use App\Services\AcademySearchCityService;

use App\Services\AcademySearchByEmptyService;
use App\Services\AcademySearchByJobService;
use App\Services\AcademySearchByCourseService;
use WP_Error;
use WP_REST_Response;




class AcademyControllerBack extends Controller
{
    private $academyService;
    private $academyDetailsService;
    private $academyCardService;
    private $academySearchAreaService;
    private $academySearchCityService;
    private $academySearchByEmptyService;
    private $academySearchByJobService;
    private $academySearchByCourseService;

    public function __construct()
    {
        $this->academyService = new AcademyService();
        $this->academyDetailsService = new AcademyDetailsService();
        $this->academySearchAreaService = new AcademySearchAreaService();
        $this->academySearchCityService = new AcademySearchCityService();
        $this->academyCardService = new AcademyCardService();
        $this->academySearchByEmptyService = new AcademySearchByEmptyService();
        $this->academySearchByJobService = new AcademySearchByJobService();
        $this->academySearchByCourseService = new AcademySearchByCourseService();
        parent::__construct('academy');
    }
    public function store($request)
    {
        global $wpdb;

        $parameters = $request->get_json_params();


        if (empty($parameters)) {
            return new WP_Error('no_data', 'No data provided for creation.', ['status' => 400]);
        }

        $paramsArray = (array) $parameters;
        $nonEmptyParams = array_filter($paramsArray, fn($value) => !empty($value));
        if (count($nonEmptyParams) < count($paramsArray)) {
            return new WP_Error(
                'missing_required_data',
                'One or more required fields are missing or empty.',
                ['status' => 400]
            );
        }

        // Make sure that the 'shortname' and 'academy_admin_id field is present
        if (empty($parameters['shortname']) || empty($parameters['academy_longname']) || empty($parameters['city']) || empty($parameters['type']) || empty($parameters['academy_admin_id'])) {
            return new WP_Error(
                'missing_required_data',
                'The shortname and academy_admin_id fields are required and cannot be empty.',
                ['status' => 400]
            );
        }

        $slug = slugify($parameters['academy_longname']) ?: '';

        $wpdb->query("START TRANSACTION");


        // Create Academy record
        $academy_id = $this->academyService->create([
            'shortname' => $parameters['shortname'],
            'academy_admin_id' => $parameters['academy_admin_id'],
            'slug' => $slug,
            'city' => $parameters['city'],
        ]);

        if ($academy_id == false) {
            $wpdb->query("ROLLBACK");
            return new WP_Error('db_create_error', 'Failed to create resource.', ['status' => 500]);
        }

        // Get City and Area IDs
        $city = $this->academySearchCityService->getOneWhere(['slug' => $parameters['city']]);

        if (!$city) {
            $wpdb->query("ROLLBACK");
            return new WP_Error('invalid_city', 'The provided city does not exist.', ['status' => 400]);
        }

        $area = $this->academySearchAreaService->getOneWhere(['id' => $city->area_id]);

        if (!$area) {
            $wpdb->query("ROLLBACK");
            return new WP_Error('invalid_area', 'The area associated with the provided city does not exist.', ['status' => 400]);
        }

        $academy_details_data = [
            'academy_id' => $academy_id,
            'academy_longname' => $parameters['academy_longname'],
            'city_slug' => $city->slug,
            'area_slug' => $area->slug,
            'area' => $area->name,
            'city' => $city->name,
        ];

        $academy_details_id = $this->academyDetailsService->create($academy_details_data);
        if ($academy_details_id == false) {
            $wpdb->query("ROLLBACK");
            return new WP_Error('db_create_error', 'Failed to create resource.', ['status' => 500]);
        }



        $academy_card_id = $this->academyCardService->create([
            'academy_name' => $parameters['shortname'],
            'academy_id' => $academy_id,
            'academy_url' => "/uczelnie-wyzsze/" . $slug,
            "promotion" => "INACTIVE-EMPTY",
            "city" => $city->name,
            "city_slug" => $city->slug,
            "area" => $area->name,
            "area_slug" => $area->slug,
            "count_faculties" => 0,
            "count_courses" => 0,
            "count_specialities" => 0,
            "type" => $parameters['type'],
        ]);

        if ($academy_card_id == false) {
            $wpdb->query("ROLLBACK");
            return new WP_Error('db_create_error', 'Failed to create academy card.', ['status' => 500]);
        }

        $academy_search_by_empty_id = $this->academySearchByEmptyService->create([
            "academy_card_id" => $academy_card_id,
            "type" => $parameters["type"],
            "area" => $area->slug,
            "city" => $city->slug,
        ]);

        if ($academy_search_by_empty_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error(
                'db_insert_error',
                'Failed to create academy_search_by_empty_id.',
                array('status' => 500)
            );
        }


        $academy_search_by_job_id = $this->academySearchByJobService->create([
            "academy_card_id" => $academy_card_id,
            "type" => $parameters["type"],
            "area" => $area->slug,
            "city" => $city->slug,
        ]);

        if ($academy_search_by_job_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error(
                'db_insert_error',
                'Failed to create academy_search_by_job_id.',
                array('status' => 500)
            );
        }

        $academy_search_by_course_id = $this->academySearchByCourseService->create([
            "academy_card_id" => $academy_card_id,
            "type" => $parameters["type"],
            "area" => $area->slug,
            "city" => $city->slug,
        ]);

        if ($academy_search_by_course_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error(
                'db_insert_error',
                'Failed to create academy_search_by_course_id.',
                array('status' => 500)
            );
        }




        $wpdb->query("COMMIT");

        return rest_ensure_response([
            "code" => 201,
            "message" => 'Created',
            "data" => $academy_id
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
        $update = $this->academyService->update($id, $parameters);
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