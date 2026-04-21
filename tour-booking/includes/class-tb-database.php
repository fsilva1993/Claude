<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TB_Database {

    public static function install() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $tours_table = $wpdb->prefix . 'tb_tours';
        dbDelta( "CREATE TABLE $tours_table (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            description longtext NOT NULL,
            duration varchar(100) NOT NULL,
            max_capacity int(11) NOT NULL DEFAULT 10,
            price decimal(10,2) NOT NULL DEFAULT 0.00,
            location varchar(255) NOT NULL,
            image_url varchar(500) DEFAULT '',
            status varchar(20) NOT NULL DEFAULT 'active',
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset_collate;" );

        $schedules_table = $wpdb->prefix . 'tb_schedules';
        dbDelta( "CREATE TABLE $schedules_table (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            tour_id bigint(20) NOT NULL,
            departure_date date NOT NULL,
            departure_time time NOT NULL,
            available_spots int(11) NOT NULL,
            status varchar(20) NOT NULL DEFAULT 'active',
            PRIMARY KEY (id),
            KEY tour_id (tour_id)
        ) $charset_collate;" );

        $bookings_table = $wpdb->prefix . 'tb_bookings';
        dbDelta( "CREATE TABLE $bookings_table (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            booking_ref varchar(20) NOT NULL UNIQUE,
            schedule_id bigint(20) NOT NULL,
            tour_id bigint(20) NOT NULL,
            first_name varchar(100) NOT NULL,
            last_name varchar(100) NOT NULL,
            email varchar(200) NOT NULL,
            phone varchar(50) NOT NULL,
            num_people int(11) NOT NULL DEFAULT 1,
            total_price decimal(10,2) NOT NULL DEFAULT 0.00,
            special_requests text DEFAULT '',
            status varchar(20) NOT NULL DEFAULT 'pending',
            payment_status varchar(20) NOT NULL DEFAULT 'unpaid',
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY schedule_id (schedule_id),
            KEY tour_id (tour_id),
            KEY email (email)
        ) $charset_collate;" );

        update_option( 'tb_db_version', TB_VERSION );
    }

    public static function deactivate() {
        // Reservado para limpieza futura
    }
}
