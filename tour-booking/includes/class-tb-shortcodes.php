<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TB_Shortcodes {

    public function __construct() {
        add_shortcode( 'tour_list', array( $this, 'render_tour_list' ) );
        add_shortcode( 'tour_booking_form', array( $this, 'render_booking_form' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_action( 'wp_ajax_tb_get_schedules', array( $this, 'ajax_get_schedules' ) );
        add_action( 'wp_ajax_nopriv_tb_get_schedules', array( $this, 'ajax_get_schedules' ) );
        add_action( 'wp_ajax_tb_submit_booking', array( $this, 'ajax_submit_booking' ) );
        add_action( 'wp_ajax_nopriv_tb_submit_booking', array( $this, 'ajax_submit_booking' ) );
    }

    public function enqueue_assets() {
        wp_enqueue_style( 'tb-public', TB_PLUGIN_URL . 'public/css/tb-public.css', array(), TB_VERSION );
        wp_enqueue_script( 'tb-public', TB_PLUGIN_URL . 'public/js/tb-public.js', array( 'jquery' ), TB_VERSION, true );
        wp_localize_script( 'tb-public', 'TB', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'tb_booking_nonce' ),
            'i18n'     => array(
                'select_schedule'    => __( 'Selecciona una fecha', 'tour-booking' ),
                'loading'            => __( 'Cargando...', 'tour-booking' ),
                'booking_success'    => __( '¡Reserva realizada con éxito!', 'tour-booking' ),
                'booking_error'      => __( 'Error al procesar la reserva. Inténtalo de nuevo.', 'tour-booking' ),
                'fill_required'      => __( 'Por favor completa todos los campos requeridos.', 'tour-booking' ),
                'no_schedules'       => __( 'No hay horarios disponibles para este tour.', 'tour-booking' ),
            ),
        ) );
    }

    public function render_tour_list( $atts ) {
        $atts  = shortcode_atts( array( 'columns' => 3 ), $atts );
        $tours = TB_Tour::get_all();
        ob_start();
        include TB_PLUGIN_DIR . 'templates/public/tour-list.php';
        return ob_get_clean();
    }

    public function render_booking_form( $atts ) {
        $atts    = shortcode_atts( array( 'tour_id' => 0 ), $atts );
        $tour_id = absint( $atts['tour_id'] );
        $tours   = TB_Tour::get_all();
        $tour    = $tour_id ? TB_Tour::get( $tour_id ) : null;
        ob_start();
        include TB_PLUGIN_DIR . 'templates/public/booking-form.php';
        return ob_get_clean();
    }

    public function ajax_get_schedules() {
        check_ajax_referer( 'tb_booking_nonce', 'nonce' );
        $tour_id   = absint( $_POST['tour_id'] ?? 0 );
        $schedules = TB_Tour::get_schedules( $tour_id );
        $options   = array();
        foreach ( $schedules as $s ) {
            if ( $s->available_spots > 0 ) {
                $options[] = array(
                    'id'     => $s->id,
                    'label'  => $s->departure_date . ' ' . substr( $s->departure_time, 0, 5 ) . ' — ' . $s->available_spots . ' ' . __( 'lugares', 'tour-booking' ),
                    'spots'  => $s->available_spots,
                );
            }
        }
        wp_send_json_success( $options );
    }

    public function ajax_submit_booking() {
        check_ajax_referer( 'tb_booking_nonce', 'nonce' );

        $required = array( 'schedule_id', 'first_name', 'last_name', 'email', 'phone', 'num_people' );
        foreach ( $required as $field ) {
            if ( empty( $_POST[ $field ] ) ) {
                wp_send_json_error( array( 'message' => __( 'Campos requeridos incompletos.', 'tour-booking' ) ) );
                return;
            }
        }

        if ( ! is_email( $_POST['email'] ) ) {
            wp_send_json_error( array( 'message' => __( 'Email inválido.', 'tour-booking' ) ) );
            return;
        }

        $result = TB_Booking::create( array(
            'schedule_id'     => absint( $_POST['schedule_id'] ),
            'first_name'      => sanitize_text_field( $_POST['first_name'] ),
            'last_name'       => sanitize_text_field( $_POST['last_name'] ),
            'email'           => sanitize_email( $_POST['email'] ),
            'phone'           => sanitize_text_field( $_POST['phone'] ),
            'num_people'      => absint( $_POST['num_people'] ),
            'special_requests' => sanitize_textarea_field( $_POST['special_requests'] ?? '' ),
        ) );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( array( 'message' => $result->get_error_message() ) );
            return;
        }

        $booking = TB_Booking::get( $result );
        TB_Mailer::send_confirmation( $booking );
        TB_Mailer::send_admin_notification( $booking );

        wp_send_json_success( array(
            'message' => sprintf(
                __( '¡Reserva confirmada! Tu código de reserva es <strong>%s</strong>. Recibirás un email de confirmación en breve.', 'tour-booking' ),
                esc_html( $booking->booking_ref )
            ),
            'booking_ref' => $booking->booking_ref,
        ) );
    }
}
