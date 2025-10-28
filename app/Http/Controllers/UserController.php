<?php
namespace App\Http\Controllers;
class UserController
{
    public function __construct()
    {
    }

    public static function getFreeUsers()
    {
        $role = 'contributor';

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

}
