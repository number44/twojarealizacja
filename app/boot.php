<?php

namespace App;



// use App\DB\Message;

use App\Http\Api;
use App\Scripts\Scripts;
use App\CPT\CustomPostType;
use App\DB\MessageTable;

// new Scripts();
Api::init();


// add_action('init', function () {
//     // if (is_admin() && class_exists('App\Admin\EmailAdmin')) {
// });

// add_action('after_setup_theme', function () {
//     // new GoogleConsent();
//     if (!get_option('lesio_eu_tables_created')) {
//         update_option('lesio_eu_tables_created', 1);
//     }
// });
$message_table = new MessageTable();
$message_table::create();

new CustomPostType('realizacje', 'Realizacja', 'Realizacje');
new CustomPostType('praca', 'Oferta Pracy', 'Ofery Pracy');
new Scripts();