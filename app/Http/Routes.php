<?php
namespace App\Http;

use App\Http\Config;

// use App\Http\Middleware\Guards; // Import the Guards class
// use WP_Error; // Still needed if WP_Error is directly used in Routes for other reasons, otherwise can be removed.

class Routes
{
    /**
     * @param string $slug
     * @param string $controller
     */
    private static function get_route_namespace()
    {
        return "lesio_theme_api/v1";
    }

    public static function academyRoutes($slug, $controller)
    {

        // $route_namespace = "studiowac/v1";
        $route_namespace = "theme_api/v1";

        $routes = [
            [
                'methods' => 'GET',
                'route' => '/' . $slug,
                'callback' => 'index'
            ],
            [
                'methods' => 'POST',
                'route' => '/' . $slug,
                'callback' => 'store'
            ],
            [
                'methods' => 'GET',
                'route' => '/' . $slug . '/(?P<id>\d+)',
                'callback' => 'show'
            ],
            [
                'methods' => 'PUT',
                'route' => '/' . $slug . '/(?P<id>\d+)',
                'callback' => 'update'
            ],
            [
                'methods' => 'PUT',
                'route' => '/' . $slug . '/update_many',
                'callback' => 'updateMany'
            ],
            [
                'methods' => 'DELETE',
                'route' => '/' . $slug . '/(?P<id>\d+)',
                'callback' => 'destroy'
            ],
            [
                'methods' => 'DELETE',
                'route' => '/' . $slug . '/delete_many',
                'callback' => 'deleteMany'
            ],
        ];
        foreach ($routes as $route) {
            register_rest_route(
                $route_namespace,
                $route['route'],
                array(
                    'methods' => $route['methods'],
                    'callback' => function ($request = null) use ($controller, $route) {
                        $controller_instance = new $controller();
                        return $controller_instance->{$route['callback']}($request);
                    },
                    'permission_callback' => '__return_true',
                )
            );
        }



    }
    public static function editorRoutes($table_name, $controller)
    {
        // $route_namespace = Config::get("route_namespace");
        $route_namespace = "twojarealizacja/v1";

        $routes = [
            [
                'methods' => 'GET',
                'route' => '/' . $table_name,
                'callback' => 'index'
            ],

            [
                'methods' => 'GET',
                'route' => "/" . $table_name . "/search",
                'callback' => 'search'
            ],
            [
                'methods' => 'PUT',
                'route' => "/" . $table_name . "/auth" . '/(?P<user_id>\d+)',
                'callback' => 'auth'
            ],
            [
                "methods" => "POST",
                'route' => "/" . $table_name . "/test",
                'callback' => "testing"
            ],
            [
                "methods" => "PUT",
                'route' => "/" . $table_name . "/authorize" . '/(?P<user_id>\d+)',
                'callback' => 'authorize'
            ],
            [
                'methods' => 'POST',
                'route' => "/" . $table_name . "/academy_data",
                'callback' => 'updateAcademyData'
            ],
            [
                'methods' => 'POST',
                'route' => "/" . $table_name . "/academy_contact_data",
                'callback' => 'updateAcademyContactData'
            ],
            [
                'methods' => 'POST',
                'route' => "/" . $table_name . "/create_course" . '/(?P<academy_details_id>\d+)',
                'callback' => 'createCourse'
            ],
            [
                'methods' => 'PUT',
                'route' => "/" . $table_name . "/update_course" . '/(?P<course_id>\d+)',
                'callback' => 'updateCourse'
            ],
            [
                'methods' => 'POST',
                'route' => "/" . $table_name . "/academy_details_tabs" . "/(?P<user_id>\d+)",
                'callback' => 'updateAcademyDetailsTabs'
            ],
            [
                'methods' => 'PUT',
                'route' => '/' . $table_name . "/courses_recrutation" . '/(?P<id>\d+)',
                'callback' => 'updateCoursesRecrutation'
            ],
            [
                'methods' => 'PUT',
                'route' => '/' . $table_name . "/courses_intro" . '/(?P<id>\d+)',
                'callback' => 'updateCoursesIntro'
            ],
            [
                'methods' => 'POST',
                'route' => '/' . $table_name . "/course_faculty",
                'callback' => 'createCourseFaculty'
            ],
            [
                'methods' => 'DELETE',
                'route' => "/" . $table_name . "/delete_faculty" . '/(?P<faculty_id>\d+)',
                'callback' => 'deleteFaculty'
            ],
            [
                'methods' => 'DELETE',
                'route' => "/" . $table_name . "/delete_course" . '/(?P<course_id>\d+)',
                'callback' => 'deleteCourse'
            ],
            [
                'methods' => 'PUT',
                'route' => '/' . $table_name . "/course_faculty" . '/(?P<id>\d+)',
                'callback' => 'updateCourseFaculty'
            ],
            [
                'methods' => 'PUT',
                'route' => "/" . $table_name . "/update_promotion" . '/(?P<promotion_id>\d+)',
                'callback' => 'updatePromotion'
            ],
            [
                'methods' => 'POST',
                'route' => "/" . $table_name . "/create_promotion",
                'callback' => 'createPromotion'
            ],
            [
                'methods' => 'DELETE',
                'route' => "/" . $table_name . "/delete_promotion" . '/(?P<promotion_id>\d+)',
                'callback' => 'deletePromotion'
            ],
            [
                'methods' => 'POST',
                'route' => '/' . $table_name,
                'callback' => 'store'
            ],
            [
                'methods' => 'GET',
                'route' => '/' . $table_name . '/(?P<id>\d+)',
                'callback' => 'show'
            ],
            [
                'methods' => 'PUT',
                'route' => '/' . $table_name . '/(?P<id>\d+)',
                'callback' => 'update'
            ],
            [
                'methods' => 'DELETE',
                'route' => '/' . $table_name . '/(?P<id>\d+)',
                'callback' => 'destroy'
            ],
        ];
        foreach ($routes as $route) {
            register_rest_route(
                $route_namespace,
                $route['route'],
                array(
                    'methods' => $route['methods'],
                    'callback' => function ($request = null) use ($controller, $route) {
                        $controller_instance = new $controller();
                        return $controller_instance->{$route['callback']}($request);
                    },
                    'permission_callback' => '__return_true',
                )
            );
        }
    }
    public static function adminRoutes($slug, $controller)
    {
        $route_namespace = Config::get("route_namespace");

        $routes = [

            [
                'methods' => 'GET',
                'route' => '/' . $slug . "/get_free_users",
                'callback' => 'getFreeUsers'
            ],
        ];









        foreach ($routes as $route) {
            register_rest_route(
                $route_namespace,
                $route['route'],
                array(
                    'methods' => $route['methods'],
                    'callback' => function ($request = null) use ($controller, $route) {
                        $controller_instance = new $controller();
                        return $controller_instance->{$route['callback']}($request);
                    },
                    'permission_callback' => '__return_true',
                )
            );
        }

    }

    public static function free($slug, $controller)
    {
        $route_namespace = self::get_route_namespace();
        $routes = [

            [
                'methods' => 'GET',
                'route' => '/' . $slug,
                'callback' => 'index'
            ],
            [
                'methods' => 'POST',
                'route' => '/' . $slug,
                'callback' => 'store'
            ],
            [
                'methods' => 'GET',
                'route' => '/' . $slug . '/(?P<id>\d+)',
                'callback' => 'show'
            ],
            [
                'methods' => 'PUT',
                'route' => '/' . $slug . '/(?P<id>\d+)',
                'callback' => 'update'
            ],
            [
                'methods' => 'DELETE',
                'route' => '/' . $slug . '/(?P<id>\d+)',
                'callback' => 'destroy'
            ],
        ];
        foreach ($routes as $route) {
            register_rest_route(
                $route_namespace,
                $route['route'],
                array(
                    'methods' => $route['methods'],
                    'callback' => function ($request = null) use ($controller, $route) {
                        $controller_instance = new $controller();
                        return $controller_instance->{$route['callback']}($request);
                    },
                    'permission_callback' => '__return_true',
                )
            );
        }


    }
    public static function options($slug, $controller)
    {
        // $route_namespace = self::get_route_namespace();
        $route_namespace = "studiowac/v1";

        $routes = [
            [
                'methods' => 'GET',
                'route' => '/' . $slug,
                'callback' => 'index'
            ],
            [
                'methods' => 'POST',
                'route' => '/' . $slug . '/get_slug',
                'callback' => 'getSlug'
            ],
            [
                'methods' => 'PUT',
                'route' => '/' . $slug,
                'callback' => 'update'
            ]
        ];
        foreach ($routes as $route) {
            register_rest_route(
                $route_namespace,
                $route['route'],
                array(
                    'methods' => $route['methods'],
                    'callback' => function ($request = null) use ($controller, $route) {
                        $controller_instance = new $controller();
                        return $controller_instance->{$route['callback']}($request);
                    },
                    'permission_callback' => '__return_true',
                    //  'permission_callback' => function($request) {
                    //      return current_user_can('manage_options');
                    //   },
                )
            );
        }
    }

    public static function freeUsers($slug, $controller)
    {
        $route_namespace = self::get_route_namespace();
        $routes = [
            [
                'methods' => 'GET',
                'route' => '/' . $slug,
                'callback' => 'index'
            ],
            [
                'methods' => 'PUT',
                'route' => '/' . $slug,
                'callback' => 'update'
            ]
        ];
        foreach ($routes as $route) {
            register_rest_route(
                $route_namespace,
                $route['route'],
                array(
                    'methods' => $route['methods'],
                    'callback' => function ($request = null) use ($controller, $route) {
                        $controller_instance = new $controller();
                        return $controller_instance->{$route['callback']}($request);
                    },
                    'permission_callback' => '__return_true',
                    //  'permission_callback' => function($request) {
                    //      return current_user_can('manage_options');
                    //   },
                )
            );
        }
    }

}