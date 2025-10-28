<?php
namespace App\Api\Controllers;

use App\Services\AcademyPromotionService;
use App\Services\AcademyService;
use App\Services\AcademyDetailsService;
use App\Services\AcademyCardService;
use App\Services\AcademySearchByCourseService;
use App\Services\AcademySearchByJobService;
use App\Services\AcademySearchByEmptyService;
use App\Traits\AcademyCardTraits;
use WP_Error;
use WP_REST_Response;
class AdminController
{
    private $academyService;
    private $academyDetailsService;
    private $academyPromotionService;
    private $academyCardService;
    private $academySearchByCourseService;
    private $academySearchByJobService;
    private $academySearchByEmptyService;
    public function __construct()
    {
        $this->academyService = new AcademyService();
        $this->academyDetailsService = new AcademyDetailsService();
        $this->academyPromotionService = new AcademyPromotionService();
        $this->academyCardService = new AcademyCardService();

        $this->academySearchByEmptyService = new AcademySearchByEmptyService();
        $this->academySearchByCourseService = new AcademySearchByCourseService();
        $this->academySearchByJobService = new AcademySearchByJobService();
    }
    public function createAcademy($request)
    {
        global $wpdb;
        $parameters = (object) $request->get_json_params();

        $paramsArray = (array) $parameters;
        $nonEmptyParams = array_filter($paramsArray, fn($value) => !empty($value));
        if (count($nonEmptyParams) < count($paramsArray)) {
            return new WP_Error(
                'missing_required_data',
                'One or more required fields are missing or empty.',
                array('status' => 400)
            );
        }

        $wpdb->query('START TRANSACTION');
        $slug = slugify($parameters->academy_longname);
        $academy_id = $this->academyService->create([
            'shortname' => $parameters->shortname,
            'city' => $parameters->city,
            'slug' => $slug,
            'academy_admin_id' => $parameters->academy_admin_id,
        ]);
        if ($academy_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error(
                'db_insert_error',
                'Failed to create academy.',
                array('status' => 500)
            );
        }
        $academyDetails_id = $this->academyDetailsService->create([
            'academy_id' => $academy_id,
            'academy_longname' => $parameters->academy_longname,
            'logo_id' => $parameters->logo_id,
            'banner_id' => $parameters->banner_id,
            'type' => $parameters->type,
            'area' => $parameters->area,
            'city' => $parameters->city,
            'city_slug' => $parameters->city_slug,
            'area_slug' => $parameters->area_slug,
        ]);
        if ($academyDetails_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error(
                'db_insert_error',
                'Failed to create academy.',
                array('status' => 500)
            );
        }
        $academy_card_id = $this->academyCardService->create([
            'academy_name' => $parameters->academy_longname,
            'academy_id' => $academy_id,
            'academy_url' => "/uczelnie-wyzsze/" . $slug,
            "promotion" => "INACTIVE-EMPTY",
            "city" => $parameters->city,
            "city_slug" => $parameters->city_slug,
            "area" => $parameters->area,
            "area_slug" => $parameters->area_slug,
            "count_faculties" => 0,
            "count_courses" => 0,
            "count_specialities" => 0,
            "type" => $parameters->type,
        ]);
        if ($academy_card_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error(
                'db_insert_error',
                'Failed to create academy_card.',
                array('status' => 500)
            );
        }
        $academy_search_by_empty_id = $this->academySearchByEmptyService->create([
            "academy_card_id" => $academy_card_id,
            "type" => $parameters->type,
            "area" => $parameters->area_slug,
            "city" => $parameters->city_slug,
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
            "type" => $parameters->type,
            "area" => $parameters->area_slug,
            "city" => $parameters->city_slug,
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
            "type" => $parameters->type,
            "area" => $parameters->area_slug,
            "city" => $parameters->city_slug,
        ]);

        if ($academy_search_by_course_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error(
                'db_insert_error',
                'Failed to create academy_search_by_course_id.',
                array('status' => 500)
            );
        }

        $wpdb->query('COMMIT');
        return rest_ensure_response([
            "parameters" => $parameters,
            "academy_id" => $academy_id,
            "academy_details_id" => $academyDetails_id,
        ]);
    }
    public static function getFreeUsers()
    {
        $role = 'contributor';
        $response = []; // Initialize an empty response array
        try {
            $users = get_users([
                'role' => $role,          // The user role you want to filter by
                'orderby' => 'registered', // Order by the registration date
                'order' => 'DESC',         // Fetch in descending order (last added first)
            ]);

            if (is_wp_error($users)) {
                // Handle WordPress error if get_users fails
                return new WP_REST_Response([
                    'status' => 500,
                    'message' => 'Error retrieving users: ' . $users->get_error_message(),
                    'data' => [],
                ], 500);
            }

            global $wpdb;
            $table_name = $wpdb->prefix . 'academy';

            // Check for database errors
            if ($wpdb->last_error) {
                return new WP_REST_Response([
                    'status' => 500,
                    'message' => 'Database error: ' . $wpdb->last_error,
                    'data' => [],
                ], 500);
            }

            $assigned_academy_users = $wpdb->get_col("SELECT academy_admin_id FROM $table_name");

            if (is_null($assigned_academy_users) && $wpdb->last_error) {
                // Handle database error if get_col fails
                return new WP_REST_Response([
                    'status' => 500,
                    'message' => 'Error retrieving assigned academy users: ' . $wpdb->last_error,
                    'data' => [],
                ], 500);
            }

            $free_users = array_filter($users, function ($user) use ($assigned_academy_users) {
                // Check if the user ID is NOT in the list of assigned academy_admin_id
                return !in_array($user->ID, (array) $assigned_academy_users);
            });

            // Re-index the array to ensure sequential numeric keys
            $free_users = array_values($free_users);

            // If everything is OK, return with status 200
            return new WP_REST_Response([
                'status' => 200,
                'message' => 'Successfully retrieved free users.',
                'data' => $free_users,
            ], 200);

        } catch (Exception $e) {
            // Catch any other unexpected exceptions
            return new WP_REST_Response([
                'status' => 500,
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
                'data' => [],
            ], 500);
        }
    }
    public static function index()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'academy';
        return $wpdb->get_results("SELECT * FROM $table_name ORDER BY id DESC");
    }
    public static function getPaginated($request)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'academy';

        return rest_ensure_response([
            "test" => "Value"
        ]);
    }
    public function updatePromoDates($request)
    {
        $id = $request->get_param('id');

        $parameters = (object) $request->get_json_params();
        global $wpdb;
        $table_name = $wpdb->prefix . 'academy';
        $success = false;
        if (empty($id)) {
            return new WP_Error(
                'missing_required_data',
                'One or more required fields are missing or empty.',
                array('status' => 400)
            );
        }
        $wpdb->query('START TRANSACTION');
        $updated_academy_id = $this->academyService->update($id, [
            'promo_bronze_start' => $parameters->promo_bronze_start,
            'promo_bronze_end' => $parameters->promo_bronze_end,
            'promo_silver_start' => $parameters->promo_silver_start,
            'promo_silver_end' => $parameters->promo_silver_end,
            'promo_gold_start' => $parameters->promo_gold_start,
            'promo_gold_end' => $parameters->promo_gold_end,

        ]);
        if ($updated_academy_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error(
                'db_insert_error',
                'Failed to  update_academy_id.',
                ['status' => 500]
            );
        }

        $academyCardTraits = new AcademyCardTraits($id);

        $updated_academy_card_id = $this->academyCardService->updateWhere(["academy_id" => $id], [
            "promotion" => $academyCardTraits->getPromotionColor()
        ]);
        if ($updated_academy_card_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error(
                'db_insert_error',
                'Failed to  update_academy_id.',
                ['status' => 500]
            );
        }
        $wpdb->query('COMMIT');
        return new WP_REST_Response([
            'status' => 'success',
            'message' => 'Academy promotion dates updated successfully',
            "data" => [
                'parameters' => $parameters,
                "promotion" => $academyCardTraits->getPromotionColor()
            ]
        ], 200);
    }
    public function updatePromotion($request)
    {
        $id = $request->get_param('id');
        $parameters = (object) $request->get_json_params();
        global $wpdb;
        $data = [
            "working_title" => $parameters->working_title,
            "media_id" => $parameters->media_id,
            "status" => $parameters->status,
            "promo_type" => $parameters->promo_type,
            "promo_start" => $parameters->promo_start,
            "promo_end" => $parameters->promo_end,
            "photo_path" => $parameters->photo_path,
            "target_url" => $parameters->target_url,
            "title" => $parameters->title,
            "subtitle" => $parameters->subtitle,
            "sticker_name" => $parameters->sticker_name,
            "sticker_color" => $parameters->sticker_color,
            "description" => $parameters->description
        ];
        $wpdb->query('START TRANSACTION');

        $updated_promotion = $this->academyPromotionService->update($id, $data);
        if ($updated_promotion === false) {
            $wpdb->query('ROLLBACK');

            return new WP_Error('resource_access_restricted', 'You do not have permission to update Promotion.', ['status' => 400]);
        }

        $wpdb->query('COMMIT');
        return rest_ensure_response([
            "updated_promotion" => $updated_promotion,
            "data" => $data
        ]);
    }
    public function show($request)
    {
        $id = $request->get_param('id');

        $academy = $this->academyService->getById($id);
        if ($academy === false) {
            return new WP_Error('db_query_error', 'Failed to retrieve academy.', ['status' => 500]);

        }
        $academyDetails = $this->academyDetailsService->getByAcademyId($academy->id);
        if ($academyDetails === false) {
            return new WP_Error('db_query_error', 'Failed to retrieve academy.', ['status' => 500]);

        }
        $academyPromotions = $this->academyPromotionService->getWhereWithMedia(["academy_id" => $academy->id]);

        if ($academyPromotions === false) {
            $status = 403;
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 403]);
        }

        return rest_ensure_response([
            "code" => 200,
            "message" => "Academys retrieved successfully",
            "data" => [
                'academy' => $academy,
                'academy_details' => $academyDetails,
                'academy_promotions' => $academyPromotions,
            ]
        ]);
    }
    public static function store($request)
    {
        global $wpdb;
        $parameters = $request->get_json_params();

        if ($parameters['shortname'] == null) {
            return rest_ensure_response(["Error" => "Shortname is required"]);
        }
        $table_name = $wpdb->prefix . 'academy';
        $r = $wpdb->insert($table_name, $parameters);
        if ($r) {
            $id = $wpdb->insert_id;
            return rest_ensure_response(["id" => $id]);
        } else {
            return rest_ensure_response(["Error" => $wpdb->last_error]);
        }
    }
    public static function update($request)
    {
        global $wpdb;
        $id = $request->get_param('id');
        $table_name = $wpdb->prefix . 'academy';
        $modifiedRes = $wpdb->update($table_name, $request->get_json_params(), array('id' => $id));
        if ($modifiedRes) {
            return rest_ensure_response($request->get_json_params());
        } else {
            return rest_ensure_response(["Error" => "Can not update"]);
        }
    }
    public static function destroy($request)
    {
        $id = $request->get_param('id');
        global $wpdb;
        $table_name = $wpdb->prefix . 'academy';
        $r = $wpdb->delete($table_name, array('id' => $id));
        return rest_ensure_response($r);
    }
    public static function search($request)
    {
        try {
            // Get search parameter (default empty string if not provided)
            $query_search = $request->get_param('query') ?? "";

            // Get pagination parameters
            $page = intval($request->get_param('page') ?? 1);
            $per_page = intval($request->get_param('per_page') ?? 10);

            // Validate pagination parameters
            if ($page < 1) {
                return new WP_Error(
                    'invalid_page',
                    'Page must be greater than or equal to 1',
                    ['status' => 400]
                );
            }
            if ($per_page < 1 || $per_page > 100) {
                return new WP_Error(
                    'invalid_per_page',
                    'Per page must be between 1 and 100',
                    ['status' => 400]
                );
            }

            // Calculate offset
            $offset = ($page - 1) * $per_page;

            global $wpdb;
            $academy_table_name = $wpdb->prefix . 'academy';
            $academy_details_table_name = $wpdb->prefix . 'academy_details'; // New table name

            // Check if tables exist
            $table_exists_academy = $wpdb->get_var("SHOW TABLES LIKE '$academy_table_name'");
            $table_exists_academy_details = $wpdb->get_var("SHOW TABLES LIKE '$academy_details_table_name'");

            if (!$table_exists_academy) {
                return new WP_Error(
                    'table_not_found',
                    'The academy table does not exist',
                    ['status' => 500]
                );
            }
            if (!$table_exists_academy_details) {
                return new WP_Error(
                    'table_not_found',
                    'The academy_details table does not exist',
                    ['status' => 500]
                );
            }

            $search_like = '%' . $wpdb->esc_like($query_search) . '%';

            // Get total matching records for pagination metadata
            // Include join in total count query as well
            $total_query = $wpdb->prepare(
                "SELECT COUNT(DISTINCT a.id) as total 
                 FROM $academy_table_name AS a
                 LEFT JOIN $academy_details_table_name AS ad 
                 ON a.id = ad.academy_id
                 WHERE a.shortname LIKE %s 
                 OR a.city LIKE %s 
                 OR ad.academy_longname LIKE %s 
                 OR ad.area LIKE %s",
                $search_like,
                $search_like,
                $search_like,
                $search_like
            );
            $total = $wpdb->get_var($total_query);

            if ($total === null && $wpdb->last_error) {
                return new WP_Error(
                    'database_error',
                    'Error counting records: ' . $wpdb->last_error,
                    ['status' => 500]
                );
            }

            // Get paginated results with LEFT JOIN
            $query = $wpdb->prepare(
                "SELECT 
                    a.*, 
                    ad.academy_longname, 
                    ad.area 
                 FROM $academy_table_name AS a
                 LEFT JOIN $academy_details_table_name AS ad 
                 ON a.id = ad.academy_id
                 WHERE a.shortname LIKE %s 
                 OR a.city LIKE %s 
                 OR ad.academy_longname LIKE %s 
                 OR ad.area LIKE %s
                 ORDER BY a.id DESC 
                 LIMIT %d OFFSET %d",
                $search_like,
                $search_like,
                $search_like,
                $search_like,
                $per_page,
                $offset
            );

            $results = $wpdb->get_results($query);

            if ($results === null && $wpdb->last_error) {
                return new WP_Error(
                    'database_error',
                    'Error retrieving records: ' . $wpdb->last_error,
                    ['status' => 500]
                );
            }

            // Create response with pagination metadata
            $response = [
                'data' => $results,
                'pagination' => [
                    'total' => (int) $total,
                    'per_page' => (int) $per_page,
                    'current_page' => (int) $page,
                    'last_page' => ceil($total / $per_page),
                    'from' => $offset + 1,
                    'to' => min($offset + $per_page, $total)
                ]
            ];

            return rest_ensure_response($response);

        } catch (\Exception $e) {
            return new WP_Error(
                'server_error',
                'An unexpected error occurred: ' . $e->getMessage(),
                ['status' => 500]
            );
        }
    }
}