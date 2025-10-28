<?php
namespace App\Db;
class Message
{
    public static function create()
    {

        global $wpdb;
        $table_name = $wpdb->prefix . 'daniel_message';
        $charset_collate = $wpdb->get_charset_collate();
        $sql = "
            CREATE TABLE IF NOT EXISTS $table_name (
                id INT UNSIGNED AUTO_INCREMENT,
                firstname VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL,
                message TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (id)
            ) $charset_collate;
        ";
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}
//                FOREIGN KEY (academy_id) REFERENCES {$wpdb->prefix}academy(id) ON DELETE CASCADE
