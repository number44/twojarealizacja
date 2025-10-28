<?php
namespace App\Http\Controllers;

use App\Services\AcademyCardService;
use App\Services\AcademyDetailsService;
use App\Services\AcademyService;
use App\Services\OldAcademySlugService;
class AcademyDetailsControllerCopy extends Controller
{
    private $academyService;
    private $academyCardService;
    private $academyDetailsService;
    private $oldAcademySlugService;
    public function __construct()
    {
        $this->academyService = new AcademyService();
        $this->academyDetailsService = new AcademyDetailsService();
        $this->oldAcademySlugService = new OldAcademySlugService();
        $this->academyCardService = new AcademyCardService();
        parent::__construct('academy_details');
    }
    public function store($request)
    {
        global $wpdb;
        $parameters = $request->get_json_params();
        if (empty($parameters)) {
            return new WP_Error('no_data', 'No data provided for creation.', ['status' => 400]);
        }
        $wpdb->query("START TRANSACTION");
        $created = $this->academyService->create($parameters);
        if ($created == false) {
            $wpdb->query("ROLLBACK");
            return new WP_Error('db_create_error', 'Failed to create resource.', ['status' => 500]);
        }

        $wpdb->query("COMMIT");
        return rest_ensure_response([
            "code" => 201,
            "message" => 'Created',
            "data" => $created
        ]);
    }

    private function createOldSlug($academy_id, $slug)
    {
        $data = [
            'academy_id' => $academy_id,
            'old_slug' => $slug
        ];

        $doesExist = $this->oldAcademySlugService->exists(['old_slug' => $slug]);

        if ($doesExist) {
            return false;
        }
        return true;
    }
}