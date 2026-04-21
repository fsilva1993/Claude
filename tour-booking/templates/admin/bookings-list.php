<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap tb-admin">
    <h1><?php _e( 'Reservas', 'tour-booking' ); ?></h1>

    <?php if ( isset( $_GET['deleted'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p><?php _e( 'Reserva eliminada.', 'tour-booking' ); ?></p></div>
    <?php endif; ?>

    <ul class="subsubsub">
        <li><a href="<?php echo esc_url( admin_url( 'admin.php?page=tb-bookings' ) ); ?>" <?php echo ! $status ? 'class="current"' : ''; ?>><?php _e( 'Todas', 'tour-booking' ); ?></a> |</li>
        <li><a href="<?php echo esc_url( admin_url( 'admin.php?page=tb-bookings&status=confirmed' ) ); ?>" <?php echo 'confirmed' === $status ? 'class="current"' : ''; ?>><?php _e( 'Confirmadas', 'tour-booking' ); ?></a> |</li>
        <li><a href="<?php echo esc_url( admin_url( 'admin.php?page=tb-bookings&status=pending' ) ); ?>" <?php echo 'pending' === $status ? 'class="current"' : ''; ?>><?php _e( 'Pendientes', 'tour-booking' ); ?></a> |</li>
        <li><a href="<?php echo esc_url( admin_url( 'admin.php?page=tb-bookings&status=cancelled' ) ); ?>" <?php echo 'cancelled' === $status ? 'class="current"' : ''; ?>><?php _e( 'Canceladas', 'tour-booking' ); ?></a></li>
    </ul>

    <?php if ( $bookings ) : ?>
    <table class="widefat fixed striped" style="margin-top:10px;">
        <thead>
            <tr>
                <th><?php _e( 'Ref.', 'tour-booking' ); ?></th>
                <th><?php _e( 'Tour', 'tour-booking' ); ?></th>
                <th><?php _e( 'Cliente', 'tour-booking' ); ?></th>
                <th><?php _e( 'Email', 'tour-booking' ); ?></th>
                <th><?php _e( 'Fecha Tour', 'tour-booking' ); ?></th>
                <th><?php _e( 'Personas', 'tour-booking' ); ?></th>
                <th><?php _e( 'Total', 'tour-booking' ); ?></th>
                <th><?php _e( 'Estado', 'tour-booking' ); ?></th>
                <th><?php _e( 'Acción', 'tour-booking' ); ?></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ( $bookings as $b ) : ?>
            <tr>
                <td><a href="<?php echo esc_url( admin_url( 'admin.php?page=tb-bookings&id=' . $b->id ) ); ?>"><?php echo esc_html( $b->booking_ref ); ?></a></td>
                <td><?php echo esc_html( $b->tour_name ); ?></td>
                <td><?php echo esc_html( $b->first_name . ' ' . $b->last_name ); ?></td>
                <td><?php echo esc_html( $b->email ); ?></td>
                <td><?php echo esc_html( $b->departure_date ); ?></td>
                <td><?php echo intval( $b->num_people ); ?></td>
                <td>$<?php echo number_format( floatval( $b->total_price ), 2 ); ?></td>
                <td><span class="tb-status tb-status-<?php echo esc_attr( $b->status ); ?>"><?php echo esc_html( $b->status ); ?></span></td>
                <td><a href="<?php echo esc_url( admin_url( 'admin.php?page=tb-bookings&id=' . $b->id ) ); ?>" class="button button-small"><?php _e( 'Ver', 'tour-booking' ); ?></a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php else : ?>
        <p><?php _e( 'No hay reservas.', 'tour-booking' ); ?></p>
    <?php endif; ?>
</div>
