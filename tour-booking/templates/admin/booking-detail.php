<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap tb-admin">
    <?php if ( ! $booking ) : ?>
        <p><?php _e( 'Reserva no encontrada.', 'tour-booking' ); ?></p>
        <?php return; endif; ?>

    <h1><?php printf( __( 'Reserva %s', 'tour-booking' ), esc_html( $booking->booking_ref ) ); ?></h1>

    <?php if ( isset( $_GET['updated'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p><?php _e( 'Estado actualizado.', 'tour-booking' ); ?></p></div>
    <?php endif; ?>

    <table class="widefat" style="max-width:700px;">
        <tr><th><?php _e( 'Tour', 'tour-booking' ); ?></th><td><?php echo esc_html( $booking->tour_name ); ?></td></tr>
        <tr><th><?php _e( 'Ubicación', 'tour-booking' ); ?></th><td><?php echo esc_html( $booking->location ); ?></td></tr>
        <tr><th><?php _e( 'Fecha de salida', 'tour-booking' ); ?></th><td><?php echo esc_html( $booking->departure_date . ' ' . $booking->departure_time ); ?></td></tr>
        <tr><th><?php _e( 'Cliente', 'tour-booking' ); ?></th><td><?php echo esc_html( $booking->first_name . ' ' . $booking->last_name ); ?></td></tr>
        <tr><th><?php _e( 'Email', 'tour-booking' ); ?></th><td><?php echo esc_html( $booking->email ); ?></td></tr>
        <tr><th><?php _e( 'Teléfono', 'tour-booking' ); ?></th><td><?php echo esc_html( $booking->phone ); ?></td></tr>
        <tr><th><?php _e( 'Personas', 'tour-booking' ); ?></th><td><?php echo intval( $booking->num_people ); ?></td></tr>
        <tr><th><?php _e( 'Total', 'tour-booking' ); ?></th><td>$<?php echo number_format( floatval( $booking->total_price ), 2 ); ?></td></tr>
        <tr><th><?php _e( 'Solicitudes especiales', 'tour-booking' ); ?></th><td><?php echo nl2br( esc_html( $booking->special_requests ) ); ?></td></tr>
        <tr><th><?php _e( 'Estado', 'tour-booking' ); ?></th><td><span class="tb-status tb-status-<?php echo esc_attr( $booking->status ); ?>"><?php echo esc_html( $booking->status ); ?></span></td></tr>
        <tr><th><?php _e( 'Pago', 'tour-booking' ); ?></th><td><?php echo esc_html( $booking->payment_status ); ?></td></tr>
        <tr><th><?php _e( 'Creada', 'tour-booking' ); ?></th><td><?php echo esc_html( $booking->created_at ); ?></td></tr>
    </table>

    <h3><?php _e( 'Actualizar Estado', 'tour-booking' ); ?></h3>
    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        <?php wp_nonce_field( 'tb_update_booking' ); ?>
        <input type="hidden" name="action" value="tb_update_booking_status">
        <input type="hidden" name="booking_id" value="<?php echo intval( $booking->id ); ?>">
        <select name="status">
            <?php foreach ( array( 'pending', 'confirmed', 'completed', 'cancelled' ) as $s ) : ?>
                <option value="<?php echo esc_attr( $s ); ?>" <?php selected( $booking->status, $s ); ?>><?php echo esc_html( ucfirst( $s ) ); ?></option>
            <?php endforeach; ?>
        </select>
        <?php submit_button( __( 'Actualizar', 'tour-booking' ), 'primary', 'submit', false ); ?>
    </form>

    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:10px;">
        <?php wp_nonce_field( 'tb_delete_booking' ); ?>
        <input type="hidden" name="action" value="tb_delete_booking">
        <input type="hidden" name="booking_id" value="<?php echo intval( $booking->id ); ?>">
        <button type="submit" class="button button-link-delete" onclick="return confirm('<?php esc_attr_e( '¿Eliminar esta reserva?', 'tour-booking' ); ?>')"><?php _e( 'Eliminar Reserva', 'tour-booking' ); ?></button>
    </form>

    <p style="margin-top:20px;"><a href="<?php echo esc_url( admin_url( 'admin.php?page=tb-bookings' ) ); ?>">&larr; <?php _e( 'Volver a Reservas', 'tour-booking' ); ?></a></p>
</div>
