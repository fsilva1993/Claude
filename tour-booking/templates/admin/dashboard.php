<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap tb-admin">
    <h1><?php _e( 'Tour Booking — Dashboard', 'tour-booking' ); ?></h1>

    <div class="tb-stats">
        <div class="tb-stat-box">
            <span class="tb-stat-number"><?php echo intval( $total_tours ); ?></span>
            <span class="tb-stat-label"><?php _e( 'Tours Activos', 'tour-booking' ); ?></span>
        </div>
        <div class="tb-stat-box">
            <span class="tb-stat-number"><?php echo intval( $total_bookings ); ?></span>
            <span class="tb-stat-label"><?php _e( 'Total Reservas', 'tour-booking' ); ?></span>
        </div>
        <div class="tb-stat-box">
            <span class="tb-stat-number"><?php echo intval( $confirmed ); ?></span>
            <span class="tb-stat-label"><?php _e( 'Confirmadas', 'tour-booking' ); ?></span>
        </div>
        <div class="tb-stat-box">
            <span class="tb-stat-number">$<?php echo number_format( floatval( $revenue ), 2 ); ?></span>
            <span class="tb-stat-label"><?php _e( 'Ingresos', 'tour-booking' ); ?></span>
        </div>
    </div>

    <h2><?php _e( 'Reservas Recientes', 'tour-booking' ); ?></h2>
    <?php if ( $recent ) : ?>
    <table class="widefat fixed striped">
        <thead>
            <tr>
                <th><?php _e( 'Ref.', 'tour-booking' ); ?></th>
                <th><?php _e( 'Tour', 'tour-booking' ); ?></th>
                <th><?php _e( 'Cliente', 'tour-booking' ); ?></th>
                <th><?php _e( 'Fecha', 'tour-booking' ); ?></th>
                <th><?php _e( 'Estado', 'tour-booking' ); ?></th>
                <th><?php _e( 'Total', 'tour-booking' ); ?></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ( $recent as $b ) : ?>
            <tr>
                <td><a href="<?php echo esc_url( admin_url( 'admin.php?page=tb-bookings&id=' . $b->id ) ); ?>"><?php echo esc_html( $b->booking_ref ); ?></a></td>
                <td><?php echo esc_html( $b->tour_name ); ?></td>
                <td><?php echo esc_html( $b->first_name . ' ' . $b->last_name ); ?></td>
                <td><?php echo esc_html( $b->departure_date ); ?></td>
                <td><span class="tb-status tb-status-<?php echo esc_attr( $b->status ); ?>"><?php echo esc_html( $b->status ); ?></span></td>
                <td>$<?php echo number_format( floatval( $b->total_price ), 2 ); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php else : ?>
        <p><?php _e( 'No hay reservas aún.', 'tour-booking' ); ?></p>
    <?php endif; ?>

    <p style="margin-top:20px;">
        <a href="<?php echo esc_url( admin_url( 'admin.php?page=tb-tours&action=new' ) ); ?>" class="button button-primary"><?php _e( '+ Nuevo Tour', 'tour-booking' ); ?></a>
        <a href="<?php echo esc_url( admin_url( 'admin.php?page=tb-bookings' ) ); ?>" class="button"><?php _e( 'Ver Todas las Reservas', 'tour-booking' ); ?></a>
    </p>
</div>
