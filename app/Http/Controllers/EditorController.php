<?php
namespace App\Http\Controllers;


use App\Services\AcademySearchByCourseService;
use App\Services\AcademySearchByEmptyService;
use App\Services\AcademySearchByJobService;
use App\Services\AcademySearchCourseService;
use App\Services\AcademyService;
use App\Services\AcademyDetailsService;
use App\Services\AcademyCardService;
use App\Services\AcademySearchGroupService;
use App\Services\AcademySearchJobService;
use App\Services\AreaService;
use App\Services\AcademyDetailsTabService;
use App\Services\AcademyCourseFacultyService;
use App\Services\AcademyCourseService;
use App\Services\AcademyPromotionService;
use App\Services\OldAcademySlugService;
use App\Traits\AcademyCardTraits;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;
class EditorController
{
    private $table_name;
    private $academyService;
    private $academyDetailsService;
    private $academyDetailsTabService;
    private $academyCourseFacultyService;
    private $academyCourseService;
    private $academyPromotionService;
    private $academySearchGroupService;
    private $academySearchJobService;
    private $academyCardService;
    private $areaService;
    private $oldAcademySlugService;
    private $academySearchByEmptyService;
    private $academySearchByJobService;
    private $academySearchByCourseService;
    private $academySearchCourseService;

    public function __construct()
    {
        global $wpdb;

        $this->academyService = new AcademyService();
        $this->academyDetailsService = new AcademyDetailsService();
        $this->areaService = new AreaService();
        $this->academyDetailsTabService = new AcademyDetailsTabService();
        $this->academyCourseFacultyService = new AcademyCourseFacultyService();
        $this->academyCourseService = new AcademyCourseService();
        $this->academyPromotionService = new AcademyPromotionService();
        $this->academySearchGroupService = new AcademySearchGroupService();
        $this->academySearchJobService = new AcademySearchJobService();
        $this->academyCardService = new AcademyCardService();
        $this->oldAcademySlugService = new OldAcademySlugService();
        $this->academySearchByEmptyService = new AcademySearchByEmptyService();
        $this->academySearchByJobService = new AcademySearchByJobService();
        $this->academySearchByCourseService = new AcademySearchByCourseService();
        $this->academySearchCourseService = new AcademySearchCourseService();
    }

    private function createCoursesArray($courses)
    {
        $courses_with_stwm = [];
        foreach ($courses as $key => $course) {
            $study_types_with_modes_array_target = [];
            if (isset($course->study_types_with_modes)) {
                // Ensure getArrayString and slugify are defined or loaded
                // Example placeholder functions if not defined:


                $study_types_with_modes_array = getArrayString($course->study_types_with_modes);

                foreach ($study_types_with_modes_array as $item) {
                    // Extract part before "("
                    preg_match('/^(.*?)\s*\(/', $item, $matches);
                    $title_pre = isset($matches[1]) ? $matches[1] : '';
                    // Transform title
                    $title = slugify($title_pre);
                    // $titles[] = $title; // If not used, remove this line
                    $title = strtolower($title);
                    $title = str_replace(
                        ["ii-stopnia", "i-stopnia"],
                        ["2-stopnia", "1-stopnia"],
                        $title
                    );
                    $title = preg_replace('/[^a-z0-9\-]+/', '', $title);
                    // Extract content inside ()
                    preg_match('/\((.*?)\)/', $item, $mode_matches);
                    $modes_str = isset($mode_matches[1]) ? $mode_matches[1] : '';
                    $modes = array_map('trim', explode(',', $modes_str));
                    $modes_transformed = [];
                    foreach ($modes as $mode) {
                        $mode = strtolower($mode);
                        $mode = str_replace(
                            ["stacjonarne", "niestacjonarne", " - ", "ń"],
                            ["stacjonarna", "niestacjonarna", "-", "n"],
                            $mode
                        );
                        $mode = preg_replace('/[^a-z0-9\-]+/', '', $mode);
                        $modes_transformed[] = $mode;
                    }
                    $study_types_with_modes_array_target[$title] = $modes_transformed;
                }
            }
            $group = "inne";
            if ($course->course_group_id != false) {
                $groupObj = (object) $this->academySearchGroupService->getById($course->course_group_id);
                if (isset($groupObj)) {
                    $group = $groupObj->slug;
                }
            }
            $job_ids = explode(",", $course->job_ids);

            // Ensure getByIds can handle empty arrays for job_ids
            $jobObjects = [];
            if (!empty($job_ids) && !(count($job_ids) === 1 && empty($job_ids[0]))) { // Handle case like "1," or empty string
                // Assuming getByIds returns an array of objects or an empty array
                $fetched_job_objects = $this->academySearchJobService->getByIds($job_ids, ['order_by' => 'name', 'order' => 'ASC']);
                if ($fetched_job_objects !== false) {
                    $jobObjects = (array) $fetched_job_objects; // Cast to array if not already
                }
            }

            $jobs = [];
            foreach ($jobObjects as $job) {
                $jobs[] = $job->slug;
            }
            $courses_with_stwm[] = [
                "academy_course" => slugify($course->course_name),
                "group" => $group,
                "jobs" => $jobs,
                "study_types_with_modes" => $study_types_with_modes_array_target,
            ];
        }
        return $courses_with_stwm;
    }

    public function updateSearches($academy_id, $academy_details_id)
    {
        if (!isset($academy_details_id)) {
            return new WP_Error('validation_error', 'Invalid input provided.', ['status' => 400]);
        }
        if (!isset($academy_id)) {
            return new WP_Error('validation_error', 'Invalid input provided.', ['status' => 400]);
        }
        global $wpdb;
        $wpdb->query('START TRANSACTION');
        $academy_card_id = $this->academyCardService->getIdWhere(['academy_id' => $academy_id]);
        if ($academy_card_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('not_found', 'Resource not found.', ['status' => 404]);
        }
        $academy = (array) $this->academyService->getOneWhere(['id' => $academy_id]);
        if ($academy === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('not_found', 'Resource not found.', ['status' => 404]);
        }
        $academyDetails = (array) $this->academyDetailsService->getOneWhere(['id' => $academy_details_id]);
        if ($academyDetails === false) {
            $wpdb->query("ROLLBACK");
            return new WP_Error('not_found', 'Resource not found.', ['status' => 404]);
        }
        $courses = $this->academyCourseService->getWhere(['academy_details_id' => $academy_details_id]);
        if ($courses === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 403]);
        }
        $courses_with_stwm = $this->createCoursesArray($courses);
        $data_by_empty_temp = [];
        $data_by_job_temp = [];
        $data_by_course_temp = [];

        foreach ($courses_with_stwm as $course) {
            foreach ($course["study_types_with_modes"] as $study_type_name => $modes) {
                foreach ($modes as $mode) {
                    $course_item = [
                        "academy_course" => $course["academy_course"],
                        "academy_card_id" => $academy_card_id,
                        "study_type" => $study_type_name,
                        "mode" => $mode,
                        "group" => $course["group"],
                        "type" => $academyDetails["type"],
                        "area" => $academyDetails["area_slug"],
                        "city" => $academyDetails["city_slug"]
                    ];
                    $data_by_course_temp[json_encode($course_item)] = $course_item;

                    $empty_item = [
                        "academy_card_id" => $academy_card_id,
                        "study_type" => $study_type_name,
                        "mode" => $mode,
                        "group" => $course["group"],
                        "type" => $academyDetails["type"],
                        "area" => $academyDetails["area_slug"],
                        "city" => $academyDetails["city_slug"]
                    ];
                    $data_by_empty_temp[json_encode($empty_item)] = $empty_item;
                }
            }
            foreach ($course["jobs"] as $job) {
                foreach ($course["study_types_with_modes"] as $study_type_name => $modes) {
                    foreach ($modes as $mode) { // No need for $mode_key here
                        $job_item = [
                            "academy_card_id" => $academy_card_id,
                            "academy_job" => $job,
                            "study_type" => $study_type_name,
                            "mode" => $mode,
                            "group" => $course["group"],
                            "type" => $academyDetails["type"],
                            "area" => $academyDetails["area_slug"],
                            "city" => $academyDetails["city_slug"]
                        ];
                        $data_by_job_temp[json_encode($job_item)] = $job_item;
                    }
                }
            }


        }
        // Convert back to indexed arrays, effectively removing duplicates
        $data_by_course = array_values($data_by_course_temp);
        $data_by_empty = array_values($data_by_empty_temp);
        $data_by_job = array_values($data_by_job_temp);

        $this->academySearchByCourseService->deleteWhere(["academy_card_id" => $academy_card_id]);
        $this->academySearchByJobService->deleteWhere(["academy_card_id" => $academy_card_id]);
        $this->academySearchByEmptyService->deleteWhere(["academy_card_id" => $academy_card_id]);


        // This work
        $inserted_ids = $this->academySearchByCourseService->createFromArray($data_by_course);
        if ($inserted_ids === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_error', 'Failed to save new records.', ['status' => 500]);
        }

        // This does not work
        $inserted_ids = $this->academySearchByJobService->createFromArray($data_by_job);
        if ($inserted_ids === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_error', 'Failed to save new records.', ['status' => 500]);
        }
        $inserted_ids = $this->academySearchByEmptyService->createFromArray($data_by_empty);
        if ($inserted_ids === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_error', 'Failed to save new records.', ['status' => 500]);
        }
        $allCourses = $this->academyCourseService->getAll(["order_by" => "course_name", "order" => "ASC"]);
        if ($allCourses === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('not_found', 'The requested resource does not exist.', ['status' => 404]);
        }
        // $delete_search_courses = $this->academySearchCourseService->deleteAll();
        // if ($delete_search_courses === false) {
        //     $wpdb->query('ROLLBACK');
        //     return new WP_Error('db_error', 'Failed to delete_search_courses delete records.', ['status' => 500]);
        // }
        $courses_name_and_slug = [];
        $temp_unique_courses = []; // Temporary array to hold serialized unique entries

        foreach ($allCourses as $key => $value) {
            $course_data = [
                "name" => $value->course_name,
                "slug" => $value->slug,
            ];
            // Serialize the array to use it as a unique key
            $serialized_course = serialize($course_data);

            // Add to the temporary array only if it's not already present
            if (!in_array($serialized_course, $temp_unique_courses)) {
                $temp_unique_courses[] = $serialized_course;
            }
        }

        foreach ($temp_unique_courses as $serialized_course) {
            $courses_name_and_slug[] = unserialize($serialized_course);
        }

        // $inserted_ids = $this->academySearchCourseService->createFromArray($courses_name_and_slug);
        // if ($inserted_ids === false) {
        //     $wpdb->query('ROLLBACK');
        //     return new WP_Error('db_error', 'Failed to save new records.', ['status' => 500]);
        // }

        $wpdb->query('COMMIT');
        $response_data = [
            "allCourses" => $allCourses,
            "courses_name_and_slug" => $courses_name_and_slug
        ];

        return rest_ensure_response($response_data);

    }
    public function testing($request)
    {
        global $wpdb;

        $parameters = $request->get_json_params();
        $name = isset($parameters['name']) ? $parameters['name'] : '';
        $slug = isset($parameters['slug']) ? $parameters['slug'] : '';


        // inzynierski

        $found = $this->academySearchCourseService->exists(['slug' => $slug]);
        if ($found === false) {
            $this->academySearchCourseService->create(['name' => $name, 'slug' => $slug]);
        }

        $resp = "found" . $name;
        return rest_ensure_response([
            "test" => $resp
        ]);
    }

    public function updateSearchBaseData($academy_id)
    {
        global $wpdb;
        $academy_card_id = $this->academyCardService->getIdWhere(['academy_id' => $academy_id]);

        if ($academy_card_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to update academy.', ['status' => 500]);
        }
        $academyDetails = $this->academyDetailsService->getOneWhere(['academy_id' => $academy_id]);
        if ($academyDetails === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to get academy.', ['status' => 500]);
        }

        $academySearchesByEmpty = $this->academySearchByEmptyService->updateWhere(
            ['academy_card_id' => $academy_card_id],
            [
                'type' => $academyDetails->type,
                'area' => $academyDetails->area_slug,
                'city' => $academyDetails->city_slug,
            ]
        );
        if ($academySearchesByEmpty === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to update academy Searches by Empty.', ['status' => 500]);
        }
        $academySearchesByJob = $this->academySearchByJobService->updateWhere(
            ['academy_card_id' => $academy_card_id],
            [
                'type' => $academyDetails->type,
                'area' => $academyDetails->area_slug,
                'city' => $academyDetails->city_slug,
            ]
        );
        if ($academySearchesByJob === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to update academy Searches by Job.', ['status' => 500]);
        }
        $academySearchesByCourse = $this->academySearchByCourseService->updateWhere(
            ['academy_card_id' => $academy_card_id],
            [
                'type' => $academyDetails->type,
                'area' => $academyDetails->area_slug,
                'city' => $academyDetails->city_slug,
            ]
        );
        if ($academySearchesByCourse === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to update academy Searches by Course.', ['status' => 500]);
        }



    }
    private function createOldSlug($academy_id, $slug)
    {
        $data = [
            'academy_id' => $academy_id,
            'old_slug' => $slug
        ];
        $this->oldAcademySlugService->create($data);
    }
    public function authorize($request)
    {
        $user_id = (int) $request->get_param('user_id');
        if ($user_id === false) {
            $status = 403;
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 403]);
        }
        $session_user = (int) get_current_user_id();
        if ($session_user !== $user_id) {
            $status = 403;
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 403]);
        }
        return rest_ensure_response([
            "code" => 200,
            "message" => "✅ Operacja zakończona pomyślnie.",
            "data" => [
                "status" => 200,
                "user_id" => $user_id,
                "session_user" => $session_user
            ]
        ]);
    }
    public function auth($request)
    {
        $user_id = $request->get_param('user_id');
        $status = 200;
        if ($user_id === false) {
            $status = 403;
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 403]);
        }
        $academy = $this->academyService->getOneWhere(["academy_admin_id" => $user_id]);
        if ($academy === false) {
            $status = 403;
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 403]);
        }

        $academyDetails = $this->academyDetailsService->getOneWhere(["academy_id" => $academy->id]);
        if ($academyDetails === false) {
            $status = 403;
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 403]);
        }

        $logo_id = $academyDetails->logo_id;
        $banner_id = $academyDetails->banner_id;
        $logo_src = "";
        $banner_src = "";
        if ($logo_id) {
            $logo_src = wp_get_attachment_image_src($logo_id, 'logo_lg');
        }
        if ($banner_id) {
            $banner_src = wp_get_attachment_image_src($banner_id, 'banner_lg');
        }

        $areas = $this->areaService->getAllAreasWithCities();
        if ($areas === false) {
            $status = 403;
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 403]);
        }
        $tabs = $this->academyDetailsTabService->getWhere(["academy_details_id" => $academyDetails->id]);
        if ($tabs === false) {
            $status = 403;
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 403]);
        }
        $course_faculties = $this->academyCourseFacultyService->getWhere(["academy_details_id" => $academyDetails->id]);
        if ($course_faculties === false) {
            $status = 403;
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 403]);
        }
        $courses = $this->academyCourseService->getWhere(["academy_details_id" => $academyDetails->id]);
        if ($courses === false) {
            $status = 403;
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 403]);
        }
        $academyPromotions = $this->academyPromotionService->getWhereWithMedia(["academy_id" => $academy->id]);

        if ($academyPromotions === false) {
            $status = 403;
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 403]);
        }

        $search_groups = $this->academySearchGroupService->getAll();

        if ($search_groups === false) {
            $status = 403;
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 403]);
        }

        return rest_ensure_response([
            "code" => $status === 200 ? "success" : "error",
            "message" => $status === 200 ? "✅ Operacja zakończona pomyślnie." : "❌ Wystapił nieznany błąd.",
            "data" => [
                "status" => $status,
                "academy" => $academy,
                "academy_details" => $academyDetails,
                "academy_details_tabs" => $tabs,
                "academy_promotions" => $academyPromotions,
                "academy_search_groups" => $search_groups,
                'course_faculties' => $course_faculties,
                'courses' => $courses,
                "media" => [
                    "logo_src" => $logo_src[0],
                    "banner_src" => $banner_src[0],
                ],
                "areas" => $areas,
            ]
        ]);
    }
    public function index()
    {
        $academies = $this->academyService->getAll();
        if ($academies === false) {
            return new WP_Error('db_query_error', 'Failed to retrieve academys.', ['status' => 500]);
        }
        return rest_ensure_response([
            "code" => 200,
            "message" => "Academys retrieved successfully",
            "data" => $academies
        ]);
    }
    public function show($request)
    {
        $academy = $this->academyService->getById($request->get_param('id'));
        if ($academy === false) {
            return new WP_Error('db_query_error', 'Failed to retrieve academy.', ['status' => 500]);
        }
        return rest_ensure_response([
            "code" => 200,
            "message" => "Academy retrieved successfully",
            "data" => $academy
        ]);
    }
    public function store($request)
    {
        $data = [
            'academy_id' => $request->get_param('academy_id'),
            'working_title' => $request->get_param('working_title'),
            'media_id' => $request->get_param('media_id'),
            'status' => $request->get_param('status'),
            'promo_type' => $request->get_param('promo_type'),
            'promo_start' => $request->get_param('promo_start'),
            'promo_end' => $request->get_param('promo_end'),
            'photo_path' => $request->get_param('photo_path'),
            'target_url' => $request->get_param('target_url'),
            'title' => $request->get_param('title'),
            'subtitle' => $request->get_param('subtitle'),
            'sticker_name' => $request->get_param('sticker_name'),
            'sticker_color' => $request->get_param('sticker_color'),
            'description' => $request->get_param('description'),
        ];
        $academy_id = $this->academyService->create($data);
        if ($academy_id === false) {
            return new WP_Error('db_insert_error', 'Failed to create academy.', ['status' => 500]);
        }
        return rest_ensure_response(["code" => 200, 'message' => 'Academy created successfully.', 'data' => $academy_id]);
    }
    public function update($request)
    {
        global $wpdb;
        $id = $request->get_param('id');
        $data = [
            'academy_id' => $request->get_param('academy_id'),
            'working_title' => $request->get_param('working_title'),
            'media_id' => $request->get_param('media_id'),
            'status' => $request->get_param('status'),
            'promo_type' => $request->get_param('promo_type'),
            'promo_start' => $request->get_param('promo_start'),
            'promo_end' => $request->get_param('promo_end'),
            'photo_path' => $request->get_param('photo_path'),
            'target_url' => $request->get_param('target_url'),
            'title' => $request->get_param('title'),
            'subtitle' => $request->get_param('subtitle'),
            'sticker_name' => $request->get_param('sticker_name'),
            'sticker_color' => $request->get_param('sticker_color'),
            'description' => $request->get_param('description'),
        ];
        $academy_id = $this->academyService->update($id, $data);
        if ($academy_id === false) {
            return new WP_Error('db_update_error', 'Failed to update academy.', ['status' => 500]);
        }
        return rest_ensure_response(["code" => 200, 'message' => 'Academy updated successfully.', 'data' => $academy_id]);
    }
    public function updateAcademyData($request)
    {
        global $wpdb;
        $wpdb->query('START TRANSACTION');
        $academy_details_id = $request->get_param('academy_details_id');
        $academy_id = $request->get_param('academy_id');

        $academyOld = $this->academyService->getOneWhere(['id' => $academy_id]);
        $slug = slugify($request->get_param('academy_longname'));
        if ($academyOld->slug != $slug) {
            $this->createOldSlug($academy_id, $slug);
        }
        $parameters = $request->get_json_params();
        $academy_details_data = [
            'academy_longname' => $request->get_param('academy_longname'),
            'banner_target_url' => $request->get_param('banner_target_url'),
            'type' => $request->get_param('type'),
            'banner_id' => $request->get_param('banner_id'),
            'logo_id' => $request->get_param('logo_id'),
        ];
        $academy_data = [
            'shortname' => $request->get_param('shortname'),
            'slug' => $slug,
        ];



        $updated_academy_id = $this->academyService->update($academy_id, $academy_data);
        if ($updated_academy_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to update academy.', ['status' => 500]);
        }
        $updated_academy_details_id = $this->academyDetailsService->update($academy_details_id, $academy_details_data);
        if ($updated_academy_details_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to update academy.', ['status' => 500]);
        }
        $academy = $this->academyService->getById($academy_id);
        if ($academy === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to update academy.', ['status' => 500]);
        }
        $academy_details = $this->academyDetailsService->getById($academy_details_id);
        if ($academy_details === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to update academy.', ['status' => 500]);
        }
        $this->updateEverything($academy_id, $academy_details_id);
        $this->updateSearchBaseData($academy_id);
        $wpdb->query('COMMIT');
        return rest_ensure_response([
            "code" => 'db_update_success',
            'message' => 'Academy data updated successfully.',
            'data' => [
                'status' => 200,
                'academy' => $academy,
                'academy_details' => $academy_details,
                'academy_id' => $academy_id,
                'academy_details_id' => $academy_details_id,
                "parameters" => $parameters
            ]
        ]);
    }
    public function updateAcademyContactData($request)
    {
        global $wpdb;
        $academy_details_id = $request->get_param('academy_details_id');
        $academy_id = $request->get_param('academy_id');

        $parameters = $request->get_json_params();
        $data = [
            'area' => $request->get_param('area'),
            'area_slug' => $request->get_param('area_slug'),
            'city' => $request->get_param('city'),
            'city_slug' => $request->get_param('city_slug'),
            'zip' => $request->get_param('zip'),
            'address' => $request->get_param('address'),
            'phone' => $request->get_param('phone'),
            'email' => $request->get_param('email'),
            'url' => $request->get_param('url'),
        ];
        $wpdb->query('START TRANSACTION');
        $updated_academy_details_id = $this->academyDetailsService->update($academy_details_id, $data);
        if ($updated_academy_details_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to update academy.', ['status' => 500]);
        }

        $updated_academy_card = $this->academyCardService->updateWhere(['academy_id' => $academy_id], [
            'city' => $data['city'],
            'city_slug' => $data['city_slug'],
            'area' => $data['area'],
            'area_slug' => $data['area_slug'],
        ]);
        if ($updated_academy_card === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to update academy.', ['status' => 500]);
        }
        $this->updateEverything($academy_id, $academy_details_id);

        $this->updateSearchBaseData($academy_id);

        $wpdb->query('COMMIT');

        return rest_ensure_response([
            "db_update_success" => 200,
            'message' => 'Academy data updated successfully.',
            'data' => [
                'status' => 200,
                'academy_details_id' => $updated_academy_details_id,
                "parameters" => $parameters
            ]
        ]);

    }
    public function updateAcademyDetailsTabs($request)
    {
        global $wpdb;
        $academy_details_id = $request->get_param('academy_details_id');
        $academy_id = $request->get_param('academy_id');
        $wpdb->query('START TRANSACTION');
        $deleted_academy_details_tabs = $this->academyDetailsTabService->deleteWhere(['academy_details_id' => $academy_details_id]);
        if ($deleted_academy_details_tabs === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to delete academy tabs.', ['status' => 506]);
        }

        $parameters = $request->get_json_params();


        $newDetailsTabs = $parameters['details_tabs'];

        foreach ($newDetailsTabs as $tab) {
            $data = [
                'academy_details_id' => $academy_details_id,
                'title' => $tab['title'],
                'slug' => slugify($tab['title']),
                'order' => $tab['order'],
                'description_html' => $tab['description_html']
            ];
            $this->academyDetailsTabService->createWithHtml($data);
            if ($updated_academy_details_id === false) {
                $wpdb->query('ROLLBACK');
                return new WP_Error('db_update_error', 'Failed to update academy.', ['status' => 501]);
            }
        }
        $this->updateEverything($academy_id, $academy_details_id);
        $wpdb->query('COMMIT');

        return rest_ensure_response([
            "db_update_success" => 200,
            'message' => 'Academy data updated successfully.',
            'data' => [
                'status' => 200,
                'academy_details_id' => $updated_academy_details_id
            ]
        ]);
    }
    private function updateCoursesCount($faculty_id)
    {
        global $wpdb;
        if ($faculty_id) {
            $count_courses = $this->academyCourseService->countWhere(['faculty_id' => $faculty_id]);
            if ($count_courses === false) {
                $wpdb->query('ROLLBACK');
                return new WP_Error('db_update_error', 'Failed to create Cours.', ['status' => 500]);
            }
            $updated_course_faculties = $this->academyCourseFacultyService->update($faculty_id, [
                'count_courses' => $count_courses
            ]);
            if ($updated_course_faculties === false) {
                $wpdb->query('ROLLBACK');
                return new WP_Error('db_update_error', 'Failed to create Cours.', ['status' => 500]);
            }
        }

    }
    public function updateEverything($academy_id, $academy_details_id)
    {
        global $wpdb;
        $academy = $this->academyService->getOneWhere(['id' => $academy_id]);
        $academyDetails = $this->academyDetailsService->getOneWhere(["academy_id" => $academy->id]);
        $academyFaculties = $this->academyCourseFacultyService->getWhere(['academy_details_id' => $academyDetails->id]);
        $academyCard = $this->academyCardService->getOneWhere(['academy_id' => $academy->id]);
        $academyCourses = $this->academyCourseService->getWhere(['academy_details_id' => $academyDetails->id]);
        foreach ($academyFaculties as $faculty) {
            $count_courses = $this->academyCourseService->countWhere(['faculty_id' => $faculty->id]);
            $updated_course_faculties = $this->academyCourseFacultyService->update($faculty->id, [
                'count_courses' => $count_courses
            ]);
            if ($updated_course_faculties === false) {
                $wpdb->query('ROLLBACK');
                return new WP_Error('db_update_error', 'Failed to create Cours.', ['status' => 500]);
            }
        }
        $count_courses = $this->academyCourseService->countWhere(['academy_details_id' => $academyDetails->id]);
        if ($count_courses === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to create Cours.', ['status' => 500]);
        }

        $count_faculties = $this->academyCourseFacultyService->countWhere(["academy_details_id" => $academyDetails->id]);
        if ($count_faculties === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to create Cours.', ['status' => 500]);
        }

        $totalSpecialities = 0;

        foreach ($academyCourses as $course) {
            if (isset($course->specialities) && is_string($course->specialities)) {
                preg_match_all('/\[\[(.*?)\]\]/', $course->specialities, $matches);
                $totalSpecialities += count($matches[1]);
            }
        }
        $academyCardTraits = new AcademyCardTraits($academy_id);
        $promotion_color = $academyCardTraits->getPromotionColor();

        // If promotion color = INACTIVE and count courses = 0 return INACTIVE-EMPTY
        if ($promotion_color === 'INACTIVE' && $count_courses === 0) {
            $promotion_color = 'INACTIVE-EMPTY';
        }
        $updated_card = $this->academyCardService->updateWhere(['academy_id' => $academy->id], [
            "academy_name" => $academyDetails->academy_longname,
            "academy_url" => "/uczelnie-wyzsze/" . $academy->slug,
            "academy_id" => $academy->id,
            "logo_id" => $academyDetails->logo_id,
            "promotion" => $promotion_color,
            "city" => $academyDetails->city,
            "city_slug" => $academyDetails->city_slug,
            "area" => $academyDetails->area,
            "area_slug" => $academyDetails->area_slug,
            'count_courses' => $count_courses,
            // 'count_faculties' => $count_faculties,
            // "count_specialities" => $totalSpecialities,
            "type" => $academyDetails->type,
        ]);
        if ($updated_card === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to create Cours.', ['status' => 500]);
        }

    }
    public function createCourse($request)
    {
        global $wpdb;
        $parameters = $request->get_json_params();
        $newCourse = $parameters['newCourse'];
        $academy_details_id = $parameters['academy_details_id'];
        $academy_id = $parameters['academy_id'];

        if ($academy_details_id === false) {
            return new WP_Error('db_update_error', 'Failed to update academy.', ['status' => 500]);
        }


        $name = $newCourse['course_name'];
        $slug = slugify($name);
        $data = [
            "academy_details_id" => $academy_details_id,
            "course_group_id" => $newCourse['course_group_id'],
            "course_name" => $newCourse["course_name"],
            "description_html" => $newCourse["description_html"],
            "faculty_id" => $newCourse["faculty_id"],
            "job_ids" => $newCourse["job_ids"],
            "languages" => $newCourse["languages"],
            "options" => $newCourse["options"],
            "order" => $newCourse["order"],
            "recrutation_html" => $newCourse["recrutation_html"],
            "slug" => slugify($newCourse["course_name"]),
            "specialities" => $newCourse["specialities"],
            "study_types_with_modes" => $newCourse["study_types_with_modes"],
        ];
        $wpdb->query('START TRANSACTION');
        $added_course = $this->academyCourseService->createWithHtml($data);
        if ($added_course === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to create Cours.', ['status' => 500]);
        }
        // $this->updateCoursesCount($parameters["faculty_id"]);
        $this->updateEverything($academy_id, $academy_details_id);
        $this->updateSearches($academy_id, $academy_details_id);
        $found = $this->academySearchCourseService->exists(['slug' => $slug]);
        if ($found === false) {
            $this->academySearchCourseService->create(['name' => $name, 'slug' => $slug]);
        }

        $wpdb->query('COMMIT');
        return rest_ensure_response([
            "db_update_success" => 200,
            'message' => 'Academy data updated successfully.',
            'data' => [
                'status' => 200,
                'academy_course_id' => $added_course,
                "parameters" => $parameters
            ]
        ]);
    }
    public function updateCourse($request)
    {
        global $wpdb;

        $parameters = $request->get_json_params();

        $course_id = $request->get_param('course_id');
        $academy_details_id = $parameters["academy_details_id"];
        $academy_id = $parameters["academy_id"];

        $request_data = [
            "courses" => $parameters['courses'],
            'academy_details_id' => $parameters['academy_details_id'],
            "newFacultyId" => $parameters['newFacultyId'],
            "oldFacultyId" => $parameters['oldFacultyId'],
        ];


        $updated_course_ids = [];
        $errors = [];
        $faculties_to_update_count = [];

        $wpdb->query('START TRANSACTION');

        foreach ($request_data['courses'] as $course_data) {
            $course_id = $course_data['id']; // Assuming each course in the array has an 'id' field
            // Use empty() to check for missing or zero ID, adjust if 0 is a valid ID.
            if (empty($course_data['id'])) {
                $errors[] = ['course_data' => $course_data, 'message' => 'Missing course ID for update.'];
                continue; // Skip to the next course if ID is missing
            }
            // Determine the faculty_id for the current course.
            // It will be newFacultyId if provided, otherwise the existing faculty_id from course_data.
            $data = [
                "academy_details_id" => $course_data['academy_details_id'] ?? null,
                "course_group_id" => $course_data['course_group_id'] ?? null,
                "course_name" => $course_data["course_name"] ?? null,
                "description_html" => $course_data["description_html"] ?? null,
                "faculty_id" => $course_data["faculty_id"], // Use the determined faculty_id
                "job_ids" => $course_data["job_ids"] ?? [],
                "languages" => $course_data["languages"] ?? [],
                "options" => $course_data["options"] ?? [],
                "order" => $course_data["order"] ?? null,
                "recrutation_html" => $course_data["recrutation_html"] ?? null,
                "slug" => slugify($course_data["course_name"] ?? null), // Use WordPress's sanitize_title
                "specialities" => $course_data["specialities"] ?? [],
                "study_types_with_modes" => $course_data["study_types_with_modes"] ?? [],
            ];
            $name = $course_data["course_name"];
            $slug = slugify($name);
            $updated_course = $this->academyCourseService->updateWithHtml($course_id, $data);
            if ($updated_course === false) {
                $errors[] = ['course_id' => $course_id, 'message' => 'Failed to update course.', 'data' => $data];
            }
        }
        if (!empty($parameters['oldFacultyId'])) {
            $this->updateCoursesCount($parameters['oldFacultyId']);
            if ($parameters['newFacultyId'] !== $parameters['oldFacultyId']) {
                $this->updateCoursesCount($parameters['newFacultyId']);
            }
        }

        // $this->updateCoursesCount($parameters['newFacultyId']);
        $courses = $this->academyCourseService->getWhere(["academy_details_id" => $request_data['academy_details_id']]);
        if ($courses === false) {
            $errors[] = ['academy_details_id' => $request_data['academy_details_id'], 'message' => 'Failed to update courses.', 'data' => $data];
        }

        $faculties = $this->academyCourseFacultyService->getWhere(["academy_details_id" => $request_data['academy_details_id']]);
        if ($faculties === false) {
            $errors[] = ['academy_details_id' => $request_data['academy_details_id'], 'message' => 'Failed to update faculties.', 'data' => $data];
        }


        $this->updateEverything($academy_id, $academy_details_id);
        if (!empty($errors)) {
            $wpdb->query('ROLLBACK');
            return new WP_Error(
                'db_update_error',
                'Failed to update some courses.',
                ['status' => 500, 'errors' => $errors]
            );
        }
        $this->updateSearches($academy_id, $academy_details_id);
        $found = $this->academySearchCourseService->exists(['slug' => $slug]);
        if ($found === false) {
            $this->academySearchCourseService->create(['name' => $name, 'slug' => $slug]);
        }

        $wpdb->query('COMMIT');
        $resp = [
            "db_update_success" => 200,
            'message' => 'Courses updated successfully.',
            'data' => [
                'status' => 200,
                'updated_course' => $updated_course,
                'courses' => $courses,
                'faculties' => $faculties,
                "academy_id" => $academy_id,
                "academy_details_id" => $academy_details_id,
                // 'updated_course_ids' => $updated_course_ids, // You can keep this if still needed
            ],

        ];
        return rest_ensure_response($resp);

    }
    public function updateCoursesRecrutation($request)
    {
        global $wpdb;
        $academy_details_id = $request->get_param('academy_details_id');
        if ($academy_details_id === false) {
            return new WP_Error('db_update_error', 'Failed to update academy.', ['status' => 500]);
        }

        $wpdb->query('START TRANSACTION');
        $academy_details_data = [
            'all_courses_recrutation_html' => $request->get_param('all_courses_recrutation_html')
        ];
        $updated_academy_details_id = $this->academyDetailsService->updateWithHtml($academy_details_id, $academy_details_data);
        if ($updated_academy_details_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to update academy.', ['status' => 500]);
        }

        $wpdb->query('COMMIT');

        return rest_ensure_response([
            "db_update_success" => 200,
            'message' => 'Academy data updated successfully.',
            'data' => [
                'status' => 200,
                'academy_details_id' => $updated_academy_details_id
            ]
        ]);

    }
    public function updateCoursesIntro($request)
    {
        global $wpdb;
        $academy_details_id = $request->get_param('academy_details_id');
        if ($academy_details_id === false) {
            return new WP_Error('db_update_error', 'Failed to update academy.', ['status' => 500]);
        }

        $wpdb->query('START TRANSACTION');
        $academy_details_data = [
            'all_courses_intro_html' => $request->get_param('all_courses_intro_html')
        ];
        $updated_academy_details_id = $this->academyDetailsService->updateWithHtml($academy_details_id, $academy_details_data);
        if ($updated_academy_details_id === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to update academy.', ['status' => 500]);
        }

        $wpdb->query('COMMIT');

        return rest_ensure_response([
            "db_update_success" => 200,
            'message' => 'Academy data updated successfully.',
            'data' => [
                'status' => 200,
                'academy_details_id' => $updated_academy_details_id
            ]
        ]);
    }
    public function deleteCourse($request)
    {
        global $wpdb;
        $course_id = $request->get_param('course_id');
        $wpdb->query('START TRANSACTION');
        $parameters = $request->get_json_params();
        $academy_details_id = $parameters["academy_details_id"];
        $academy_id = $parameters["academy_id"];
        $course = $this->academyCourseService->getById($course_id);
        if ($course === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_query_error', 'Failed to retrieve course.', ['status' => 500]);
        }
        $deleted_course = $this->academyCourseService->delete($course_id);
        if (!$deleted_course) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to delete course.', ['status' => 500]);
        }
        // if ($course->faculty_id) {
        //     $this->updateCoursesCount($course->faculty_id);
        // }
        $this->updateEverything($academy_id, $academy_details_id);
        $this->updateSearches($academy_id, $academy_details_id);

        $wpdb->query('COMMIT');
        return rest_ensure_response([
            "db_update_success" => 200,
            'message' => 'Coursesss deleted successfully.',
            'course_id' => $course->id,
            "academy_id" => $academy_id,
            "academy_details_id" => $academy_details_id,
        ]);
    }
    public function deleteFaculty($request)
    {
        global $wpdb;
        $faculty_id = $request->get_param('faculty_id');

        $parameters = $request->get_json_params();

        $academy_id = $parameters["academy_id"];
        $academy_details_id = $parameters["academy_details_id"];


        $wpdb->query('START TRANSACTION');

        $deleted_faculty = $this->academyCourseFacultyService->delete($faculty_id);
        if ($deleted_faculty === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to delete faculty.', ['status' => 500]);
        }

        $this->updateEverything($academy_id, $academy_details_id);
        $wpdb->query('COMMIT');

        return rest_ensure_response([
            "db_update_success" => 200,
            'message' => 'Faculty deleted successfully.',
            'data' => [
                'status' => 200,
                'faculty_id' => $faculty_id
            ]
        ]);
    }
    public function createCourseFaculty($request)
    {
        global $wpdb;
        $parameters = $request->get_json_params();
        $academy_id = $parameters['academy_id'];
        $academy_details_id = $parameters['academy_details_id'];
        $course_faculties = $parameters['course_faculties'];
        $updated = [];
        $created = [];
        $data = []; // Initialize $data outside the loop if it's used after
        $wpdb->query('START TRANSACTION');

        foreach ($course_faculties as $faculty) {
            $data = [
                'academy_details_id' => $parameters['academy_details_id'],
                'name' => $faculty['name'], // Changed from title to name based on your image and typical faculty structure
                'order' => $faculty['order'],
                'faculty_intro_html' => $faculty['faculty_intro_html'],
                'faculty_recrutation_html' => $faculty['faculty_recrutation_html'],
                'count_courses' => isset($faculty['count_courses']) ? (int) $faculty['count_courses'] : 0, // Ensure integer type
            ];
            // Check for id being 0 or null/empty string
            if (empty($faculty["id"]) || $faculty["id"] == 0) {
                // Create new faculty
                $facultyCreatedId = $this->academyCourseFacultyService->createWithHtml($data); // Call the create method of THIS service
                if ($facultyCreatedId === false) {
                    $wpdb->query('ROLLBACK');
                    return rest_ensure_response([
                        "db_update_success" => 500,
                        'message' => 'Error creating faculty.',
                        'data' => [
                            'error' => 'Creation failed for one or more faculties.',
                            'faculty_data' => $data
                        ]
                    ]);
                }
                $created[] = $facultyCreatedId;
                // Assuming updateCoursesCount uses the ID of the newly created faculty
                // You need to pass the ID returned from the create method.
                // $this->updateCoursesCount($facultyCreatedId);
            } else {
                // Update existing faculty
                $facultyIdToUpdate = (int) $faculty["id"]; // Ensure ID is integer
                $facultyUpdated = $this->academyCourseFacultyService->updateWithHtml($facultyIdToUpdate, $data); // Call the update method of THIS service

                if ($facultyUpdated === false) {
                    $wpdb->query('ROLLBACK');
                    return rest_ensure_response([
                        "db_update_success" => 500,
                        'message' => 'Error updating faculty.',
                        'data' => [
                            'error' => 'Update failed for one or more faculties.',
                            'faculty_data' => $data,
                            'faculty_id' => $facultyIdToUpdate
                        ]
                    ]);
                }
                // If update was successful (true or 0 rows affected), add to updated list
                if ($facultyUpdated !== false) {
                    $updated[] = $facultyIdToUpdate; // Add the ID of the updated faculty
                }
            }
        }
        // all faculties where academy_details_id = $parameters['academy_details_id']
        $all_faculties_in_details = $this->academyCourseFacultyService->getWhere(["academy_details_id" => $parameters['academy_details_id']]);
        if ($all_faculties_in_details === false) {
            $wpdb->query('ROLLBACK');
            return rest_ensure_response([
                "db_update_success" => 500,
                'message' => 'Error retrieving faculties after update/create.',
                'data' => [
                    'error' => 'Failed to retrieve all faculties.',
                ]
            ]);
        }

        foreach ($all_faculties_in_details as $faculty) {
            $this->updateCoursesCount($faculty->id);
        }
        $this->updateEverything($academy_id, $academy_details_id);

        $wpdb->query('COMMIT');

        return rest_ensure_response([
            "db_update_success" => 200,
            'message' => 'Academy course Faculty updated successfully.',
            'data' => [
                'updated' => $updated,
                'created' => $created,
                "course_faculties" => $course_faculties,
                "parameters" => $parameters,
                "faculties" => $all_faculties_in_details,
            ]
        ]);
    }
    public function createPromotion($request)
    {
        global $wpdb;
        $parameters = $request->get_json_params();
        $wpdb->query('START TRANSACTION');

        $created_promotion = $this->academyPromotionService->create($parameters);
        if ($created_promotion === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to create promotion.', ['status' => 500]);
        }
        $academyPromotions = $this->academyPromotionService->getWhereWithMedia(["id" => $created_promotion]);

        if ($academyPromotions === false) {
            $status = 411;
            $wpdb->query('ROLLBACK');

            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 411]);
        }

        $wpdb->query('COMMIT');
        return rest_ensure_response([
            "db_update_success" => 200,
            'message' => 'Promotion created successfully.',
            'data' => [
                'status' => 200,
                'promotion_id' => $created_promotion,
                'promotion' => $academyPromotions[0]
            ]
        ]);

    }
    public function updatePromotion($request)
    {
        global $wpdb;
        $promotion_id = $request->get_param('promotion_id');
        $parameters = $request->get_json_params();
        $academy_id = $parameters['academy_id'];


        $wpdb->query('START TRANSACTION');
        $updated_promotion = $this->academyPromotionService->update($promotion_id, $parameters);
        if ($updated_promotion === false) {
            $wpdb->query('ROLLBACK');
            return new WP_Error('db_update_error', 'Failed to update promotion.', ['status' => 500]);
        }


        $academyPromotions = $this->academyPromotionService->getWhereWithMedia(["academy_id" => $academy_id]);

        if ($academyPromotions === false) {
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 411]);
        }

        $wpdb->query('COMMIT');
        return rest_ensure_response([
            "db_update_success" => 200,
            'message' => 'Promotion data updated successfully.',
            'data' => [
                'status' => 200,
                'promotion' => $updated_promotion,
                'promotions' => $academyPromotions
            ]
        ]);

    }
    public function deletePromotion($request)
    {
        global $wpdb;
        $promotion_id = $request->get_param('promotion_id');
        $academyPromotions = $this->academyPromotionService->getWhereWithMedia(["id" => $promotion_id]);
        if ($academyPromotions === false) {
            return new WP_Error('resource_access_restricted', 'You do not have permission to access data.', ['status' => 411]);
        }

        $wpdb->query('START TRANSACTION');
        $deleted_promotion = $this->academyPromotionService->delete($promotion_id);
        if ($deleted_promotion === false) {

            $wpdb->query('ROLLBACK');

            return new WP_Error('db_update_error', 'Failed to delete promotion.', ['status' => 500]);
        }

        $wpdb->query('COMMIT');

        return rest_ensure_response([
            "db_update_success" => 200,
            'message' => 'Promotion deleted successfully.',
            'data' => [
                'status' => 200,
                'promotion' => $deleted_promotion
            ]
        ]);
    }
    public function destroy($request)
    {
        global $wpdb;
        $id = $request->get_param('id');
        $academy_id = $this->academyService->delete($id);
        if ($academy_id === false) {
            return new WP_Error('db_delete_error', 'Failed to delete academy.', ['status' => 500]);
        }
        return rest_ensure_response(["code" => 200, 'message' => 'Academy deleted successfully.', 'data' => $academy_id]);
    }
    public function search($request)
    {
        global $wpdb;
        $search = $request->get_param('search');
        try {
            $results = $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM {$this->table_name} WHERE 
                     working_title LIKE %s OR 
                     title LIKE %s OR 
                     subtitle LIKE %s OR
                     description LIKE %s",
                '%' . $wpdb->esc_like($search) . '%',
                '%' . $wpdb->esc_like($search) . '%',
                '%' . $wpdb->esc_like($search) . '%',
                '%' . $wpdb->esc_like($search) . '%'
            ));
            return rest_ensure_response($results);
        } catch (\Exception $e) {
            return new WP_Error('db_query_error', 'Failed to search academys. ' . $e->getMessage(), ['status' => 500]);
        }
    }
}