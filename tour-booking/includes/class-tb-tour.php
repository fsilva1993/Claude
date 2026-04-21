<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TB_Tour {

    public static function get_all( $args = array() ) {
        global $wpdb;
        $table   = $wpdb->prefix . 'tb_tours';
        $status  = isset( $args['status'] ) ? $args['status'] : 'active';
        $results = $wpdb->get_results(
            $wpdb->prepare( "SELECT * FROM $table WHERE status = %s ORDER BY name ASC", $status )
        );
        return $results ? $results : array();
    }

    public static function get( $id ) {
        global $wpdb;
        $table = $wpdb->prefix . 'tb_tours';
        return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id = %d", absint( $id ) ) );
    }

    public static function create( $data ) {
        global $wpdb;
        $table = $wpdb->prefix . 'tb_tours';
        $inserted = $wpdb->insert( $table, array(
            'name'         => sanitize_text_field( $data['name'] ),
            'description'  => wp_kses_post( $data['description'] ),
            'duration'     => sanitize_text_field( $data['duration'] ),
            'max_capacity' => absint( $data['max_capacity'] ),
            'price'        => floatval( $data['price'] ),
            'location'     => sanitize_text_field( $data['location'] ),
            'image_url'    => esc_url_raw( $data['image_url'] ),
            'status'       => 'active',
        ), array( '%s', '%s', '%s', '%d', '%f', '%s', '%s', '%s' ) );

        return $inserted ? $wpdb->insert_id : false;
    }

    public static function update( $id, $data ) {
        global $wpdb;
        $table = $wpdb->prefix . 'tb_tours';
        return $wpdb->update( $table, array(
            'name'         => sanitize_text_field( $data['name'] ),
            'description'  => wp_kses_post( $data['description'] ),
            'duration'     => sanitize_text_field( $data['duration'] ),
            'max_capacity' => absint( $data['max_capacity'] ),
            'price'        => floatval( $data['price'] ),
            'location'     => sanitize_text_field( $data['location'] ),
            'image_url'    => esc_url_raw( $data['image_url'] ),
            'status'       => sanitize_text_field( $data['status'] ),
        ), array( 'id' => absint( $id ) ), array( '%s', '%s', '%s', '%d', '%f', '%s', '%s', '%s' ), array( '%d' ) );
    }

    public static function delete( $id ) {
        global $wpdb;
        $wpdb->delete( $wpdb->prefix . 'tb_schedules', array( 'tour_id' => absint( $id ) ), array( '%d' ) );
        return $wpdb->delete( $wpdb->prefix . 'tb_tours', array( 'id' => absint( $id ) ), array( '%d' ) );
    }

    public static function get_schedules( $tour_id, $future_only = true ) {
        global $wpdb;
        $table = $wpdb->prefix . 'tb_schedules';
        $where = $future_only
            ? $wpdb->prepare( "WHERE tour_id = %d AND departure_date >= CURDATE() AND status = 'active' ORDER BY departure_date ASC, departure_time ASC", absint( $tour_id ) )
            : $wpdb->prepare( "WHERE tour_id = %d ORDER BY departure_date DESC", absint( $tour_id ) );
        return $wpdb->get_results( "SELECT * FROM $table $where" );
    }

    public static function add_schedule( $data ) {
        global $wpdb;
        $table    = $wpdb->prefix . 'tb_schedules';
        $tour     = self::get( $data['tour_id'] );
        $capacity = $tour ? absint( $tour->max_capacity ) : absint( $data['available_spots'] );
        $inserted = $wpdb->insert( $table, array(
            'tour_id'        => absint( $data['tour_id'] ),
            'departure_date' => sanitize_text_field( $data['departure_date'] ),
            'departure_time' => sanitize_text_field( $data['departure_time'] ),
            'available_spots' => isset( $data['available_spots'] ) ? absint( $data['available_spots'] ) : $capacity,
            'status'         => 'active',
        ), array( '%d', '%s', '%s', '%d', '%s' ) );
        return $inserted ? $wpdb->insert_id : false;
    }

    public static function delete_schedule( $schedule_id ) {
        global $wpdb;
        return $wpdb->delete( $wpdb->prefix . 'tb_schedules', array( 'id' => absint( $schedule_id ) ), array( '%d' ) );
    }
}
