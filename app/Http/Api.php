<?php
namespace App\Http;
use App\Http\Routes;

class Api
{
    public static function init()
    {
        add_action(
            'rest_api_init',
            function () {



                Routes::academyRoutes('academy', 'App\Http\Controllers\AcademyController');
                Routes::academyRoutes('message', 'App\Http\Controllers\MessageController');

                // Routes::adminRoutes('admin', 'App\Http\Controllers\AdminController');
            }
        );
    }
}