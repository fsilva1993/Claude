<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TB_Booking {

    public static function get_all( $args = array() ) {
        global $wpdb;
        $bookings = $wpdb->prefix . 'tb_bookings';
        $tours    = $wpdb->prefix . 'tb_tours';
        $sched    = $wpdb->prefix . 'tb_schedules';

        $where  = '';
        $params = array();

        if ( ! empty( $args['status'] ) ) {
            $where   .= ' AND b.status = %s';
            $params[] = $args['status'];
        }
        if ( ! empty( $args['tour_id'] ) ) {
            $where   .= ' AND b.tour_id = %d';
            $params[] = absint( $args['tour_id'] );
        }

        $sql = "SELECT b.*, t.name AS tour_name, s.departure_date, s.departure_time
                FROM $bookings b
                LEFT JOIN $tours t ON b.tour_id = t.id
                LEFT JOIN $sched s ON b.schedule_id = s.id
                WHERE 1=1 $where
                ORDER BY b.created_at DESC";

        if ( $params ) {
            $sql = $wpdb->prepare( $sql, ...$params );
        }

        return $wpdb->get_results( $sql );
    }

    public static function get( $id ) {
        global $wpdb;
        $bookings = $wpdb->prefix . 'tb_bookings';
        $tours    = $wpdb->prefix . 'tb_tours';
        $sched    = $wpdb->prefix . 'tb_schedules';
        return $wpdb->get_row( $wpdb->prepare(
            "SELECT b.*, t.name AS tour_name, t.location, s.departure_date, s.departure_time
             FROM $bookings b
             LEFT JOIN $tours t ON b.tour_id = t.id
             LEFT JOIN $sched s ON b.schedule_id = s.id
             WHERE b.id = %d",
            absint( $id )
        ) );
    }

    public static function get_by_ref( $ref ) {
        global $wpdb;
        $table = $wpdb->prefix . 'tb_bookings';
        return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE booking_ref = %s", sanitize_text_field( $ref ) ) );
    }

    public static function create( $data ) {
        global $wpdb;
        $sched_table = $wpdb->prefix . 'tb_schedules';
        $book_table  = $wpdb->prefix . 'tb_bookings';

        $schedule_id = absint( $data['schedule_id'] );
        $num_people  = absint( $data['num_people'] );

        $schedule = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $sched_table WHERE id = %d", $schedule_id ) );
        if ( ! $schedule || $schedule->available_spots < $num_people ) {
            return new WP_Error( 'no_spots', __( 'No hay suficientes lugares disponibles.', 'tour-booking' ) );
        }

        $tour = TB_Tour::get( $schedule->tour_id );
        if ( ! $tour ) {
            return new WP_Error( 'no_tour', __( 'Tour no encontrado.', 'tour-booking' ) );
        }

        $total = $tour->price * $num_people;
        $ref   = strtoupper( 'TB-' . substr( uniqid(), -8 ) );

        $inserted = $wpdb->insert( $book_table, array(
            'booking_ref'     => $ref,
            'schedule_id'     => $schedule_id,
            'tour_id'         => absint( $schedule->tour_id ),
            'first_name'      => sanitize_text_field( $data['first_name'] ),
            'last_name'       => sanitize_text_field( $data['last_name'] ),
            'email'           => sanitize_email( $data['email'] ),
            'phone'           => sanitize_text_field( $data['phone'] ),
            'num_people'      => $num_people,
            'total_price'     => $total,
            'special_requests' => sanitize_textarea_field( $data['special_requests'] ?? '' ),
            'status'          => 'confirmed',
            'payment_status'  => 'unpaid',
        ), array( '%s', '%d', '%d', '%s', '%s', '%s', '%s', '%d', '%f', '%s', '%s', '%s' ) );

        if ( ! $inserted ) {
            return new WP_Error( 'db_error', __( 'Error al crear la reserva.', 'tour-booking' ) );
        }

        $booking_id = $wpdb->insert_id;

        $wpdb->query( $wpdb->prepare(
            "UPDATE $sched_table SET available_spots = available_spots - %d WHERE id = %d",
            $num_people,
            $schedule_id
        ) );

        return $booking_id;
    }

    public static function update_status( $id, $status ) {
        global $wpdb;
        $allowed = array( 'confirmed', 'pending', 'cancelled', 'completed' );
        if ( ! in_array( $status, $allowed, true ) ) {
            return false;
        }
        $table = $wpdb->prefix . 'tb_bookings';

        if ( 'cancelled' === $status ) {
            $booking = self::get( $id );
            if ( $booking && 'cancelled' !== $booking->status ) {
                $sched = $wpdb->prefix . 'tb_schedules';
                $wpdb->query( $wpdb->prepare(
                    "UPDATE $sched SET available_spots = available_spots + %d WHERE id = %d",
                    absint( $booking->num_people ),
                    absint( $booking->schedule_id )
                ) );
            }
        }

        return $wpdb->update( $table, array( 'status' => $status ), array( 'id' => absint( $id ) ), array( '%s' ), array( '%d' ) );
    }

    public static function delete( $id ) {
        global $wpdb;
        return $wpdb->delete( $wpdb->prefix . 'tb_bookings', array( 'id' => absint( $id ) ), array( '%d' ) );
    }
}
