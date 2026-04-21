<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TB_Admin {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'register_menus' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_action( 'admin_post_tb_save_tour', array( $this, 'handle_save_tour' ) );
        add_action( 'admin_post_tb_delete_tour', array( $this, 'handle_delete_tour' ) );
        add_action( 'admin_post_tb_add_schedule', array( $this, 'handle_add_schedule' ) );
        add_action( 'admin_post_tb_delete_schedule', array( $this, 'handle_delete_schedule' ) );
        add_action( 'admin_post_tb_update_booking_status', array( $this, 'handle_update_booking_status' ) );
        add_action( 'admin_post_tb_delete_booking', array( $this, 'handle_delete_booking' ) );
    }

    public function register_menus() {
        add_menu_page(
            __( 'Tour Booking', 'tour-booking' ),
            __( 'Tour Booking', 'tour-booking' ),
            'manage_options',
            'tour-booking',
            array( $this, 'page_dashboard' ),
            'dashicons-location-alt',
            30
        );
        add_submenu_page( 'tour-booking', __( 'Dashboard', 'tour-booking' ), __( 'Dashboard', 'tour-booking' ), 'manage_options', 'tour-booking', array( $this, 'page_dashboard' ) );
        add_submenu_page( 'tour-booking', __( 'Tours', 'tour-booking' ), __( 'Tours', 'tour-booking' ), 'manage_options', 'tb-tours', array( $this, 'page_tours' ) );
        add_submenu_page( 'tour-booking', __( 'Reservas', 'tour-booking' ), __( 'Reservas', 'tour-booking' ), 'manage_options', 'tb-bookings', array( $this, 'page_bookings' ) );
    }

    public function enqueue_assets( $hook ) {
        if ( strpos( $hook, 'tour-booking' ) === false && strpos( $hook, 'tb-tours' ) === false && strpos( $hook, 'tb-bookings' ) === false ) {
            return;
        }
        wp_enqueue_style( 'tb-admin', TB_PLUGIN_URL . 'public/css/tb-admin.css', array(), TB_VERSION );
    }

    public function page_dashboard() {
        global $wpdb;
        $total_tours    = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}tb_tours WHERE status='active'" );
        $total_bookings = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}tb_bookings" );
        $confirmed      = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}tb_bookings WHERE status='confirmed'" );
        $revenue        = $wpdb->get_var( "SELECT SUM(total_price) FROM {$wpdb->prefix}tb_bookings WHERE status='confirmed'" );
        $recent         = TB_Booking::get_all( array() );
        $recent         = array_slice( $recent, 0, 5 );
        include TB_PLUGIN_DIR . 'templates/admin/dashboard.php';
    }

    public function page_tours() {
        $action  = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : 'list';
        $tour_id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;

        if ( 'edit' === $action || 'new' === $action ) {
            $tour      = $tour_id ? TB_Tour::get( $tour_id ) : null;
            $schedules = $tour_id ? TB_Tour::get_schedules( $tour_id, false ) : array();
            include TB_PLUGIN_DIR . 'templates/admin/tour-form.php';
        } else {
            $tours = TB_Tour::get_all( array( 'status' => 'active' ) );
            include TB_PLUGIN_DIR . 'templates/admin/tours-list.php';
        }
    }

    public function page_bookings() {
        $booking_id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
        if ( $booking_id ) {
            $booking = TB_Booking::get( $booking_id );
            include TB_PLUGIN_DIR . 'templates/admin/booking-detail.php';
        } else {
            $status   = isset( $_GET['status'] ) ? sanitize_text_field( $_GET['status'] ) : '';
            $bookings = TB_Booking::get_all( $status ? array( 'status' => $status ) : array() );
            include TB_PLUGIN_DIR . 'templates/admin/bookings-list.php';
        }
    }

    public function handle_save_tour() {
        if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'tb_save_tour' ) ) {
            wp_die( 'Acceso denegado.' );
        }

        $data = array(
            'name'         => $_POST['name'] ?? '',
            'description'  => $_POST['description'] ?? '',
            'duration'     => $_POST['duration'] ?? '',
            'max_capacity' => $_POST['max_capacity'] ?? 10,
            'price'        => $_POST['price'] ?? 0,
            'location'     => $_POST['location'] ?? '',
            'image_url'    => $_POST['image_url'] ?? '',
            'status'       => $_POST['status'] ?? 'active',
        );

        $tour_id = isset( $_POST['tour_id'] ) ? absint( $_POST['tour_id'] ) : 0;

        if ( $tour_id ) {
            TB_Tour::update( $tour_id, $data );
            $redirect_id = $tour_id;
        } else {
            $redirect_id = TB_Tour::create( $data );
        }

        wp_redirect( admin_url( 'admin.php?page=tb-tours&action=edit&id=' . $redirect_id . '&saved=1' ) );
        exit;
    }

    public function handle_delete_tour() {
        if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'tb_delete_tour' ) ) {
            wp_die( 'Acceso denegado.' );
        }
        $id = absint( $_POST['tour_id'] ?? 0 );
        if ( $id ) {
            TB_Tour::delete( $id );
        }
        wp_redirect( admin_url( 'admin.php?page=tb-tours&deleted=1' ) );
        exit;
    }

    public function handle_add_schedule() {
        if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'tb_add_schedule' ) ) {
            wp_die( 'Acceso denegado.' );
        }
        $tour_id = absint( $_POST['tour_id'] ?? 0 );
        TB_Tour::add_schedule( array(
            'tour_id'         => $tour_id,
            'departure_date'  => sanitize_text_field( $_POST['departure_date'] ?? '' ),
            'departure_time'  => sanitize_text_field( $_POST['departure_time'] ?? '' ),
            'available_spots' => absint( $_POST['available_spots'] ?? 0 ),
        ) );
        wp_redirect( admin_url( 'admin.php?page=tb-tours&action=edit&id=' . $tour_id . '&schedule_added=1' ) );
        exit;
    }

    public function handle_delete_schedule() {
        if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'tb_delete_schedule' ) ) {
            wp_die( 'Acceso denegado.' );
        }
        $schedule_id = absint( $_POST['schedule_id'] ?? 0 );
        $tour_id     = absint( $_POST['tour_id'] ?? 0 );
        TB_Tour::delete_schedule( $schedule_id );
        wp_redirect( admin_url( 'admin.php?page=tb-tours&action=edit&id=' . $tour_id . '&schedule_deleted=1' ) );
        exit;
    }

    public function handle_update_booking_status() {
        if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'tb_update_booking' ) ) {
            wp_die( 'Acceso denegado.' );
        }
        $id     = absint( $_POST['booking_id'] ?? 0 );
        $status = sanitize_text_field( $_POST['status'] ?? '' );
        TB_Booking::update_status( $id, $status );
        wp_redirect( admin_url( 'admin.php?page=tb-bookings&id=' . $id . '&updated=1' ) );
        exit;
    }

    public function handle_delete_booking() {
        if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'tb_delete_booking' ) ) {
            wp_die( 'Acceso denegado.' );
        }
        $id = absint( $_POST['booking_id'] ?? 0 );
        TB_Booking::delete( $id );
        wp_redirect( admin_url( 'admin.php?page=tb-bookings&deleted=1' ) );
        exit;
    }
}
