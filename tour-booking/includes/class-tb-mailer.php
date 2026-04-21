<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class TB_Mailer {

    public static function send_confirmation( $booking ) {
        if ( ! $booking ) {
            return;
        }

        $subject = sprintf(
            __( '[%s] Confirmación de reserva %s', 'tour-booking' ),
            get_bloginfo( 'name' ),
            $booking->booking_ref
        );

        $message = self::confirmation_template( $booking );

        self::send( $booking->email, $subject, $message );
    }

    public static function send_admin_notification( $booking ) {
        if ( ! $booking ) {
            return;
        }

        $subject = sprintf(
            __( 'Nueva reserva %s — %s', 'tour-booking' ),
            $booking->booking_ref,
            $booking->tour_name
        );

        $lines = array(
            sprintf( __( 'Nueva reserva recibida en %s.', 'tour-booking' ), get_bloginfo( 'name' ) ),
            '',
            sprintf( __( 'Referencia: %s', 'tour-booking' ), $booking->booking_ref ),
            sprintf( __( 'Tour: %s', 'tour-booking' ), $booking->tour_name ),
            sprintf( __( 'Fecha: %s %s', 'tour-booking' ), $booking->departure_date, $booking->departure_time ),
            sprintf( __( 'Cliente: %s %s', 'tour-booking' ), $booking->first_name, $booking->last_name ),
            sprintf( __( 'Email: %s', 'tour-booking' ), $booking->email ),
            sprintf( __( 'Teléfono: %s', 'tour-booking' ), $booking->phone ),
            sprintf( __( 'Personas: %d', 'tour-booking' ), $booking->num_people ),
            sprintf( __( 'Total: $%s', 'tour-booking' ), number_format( $booking->total_price, 2 ) ),
            '',
            admin_url( 'admin.php?page=tb-bookings&id=' . $booking->id ),
        );

        self::send( get_option( 'admin_email' ), $subject, implode( "\n", $lines ) );
    }

    private static function confirmation_template( $booking ) {
        $site = get_bloginfo( 'name' );

        ob_start();
        ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
  .container { max-width: 560px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden; }
  .header { background: #2563eb; color: #fff; padding: 28px 32px; }
  .header h1 { margin: 0; font-size: 1.4rem; }
  .body { padding: 28px 32px; }
  .ref { font-size: 1.8rem; font-weight: 700; color: #2563eb; letter-spacing: 2px; margin: 16px 0; }
  table { width: 100%; border-collapse: collapse; margin: 20px 0; }
  th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #e5e7eb; }
  th { background: #f9fafb; font-weight: 600; width: 40%; color: #555; }
  .total td { font-weight: 700; font-size: 1.1rem; color: #2563eb; }
  .footer { background: #f9fafb; padding: 16px 32px; font-size: .8rem; color: #888; text-align: center; }
</style>
</head>
<body>
<div class="container">
  <div class="header">
    <h1><?php printf( esc_html__( '¡Reserva Confirmada! — %s', 'tour-booking' ), esc_html( $site ) ); ?></h1>
  </div>
  <div class="body">
    <p><?php printf( esc_html__( 'Hola %s,', 'tour-booking' ), esc_html( $booking->first_name ) ); ?></p>
    <p><?php _e( 'Tu reserva ha sido confirmada. A continuación encontrarás los detalles:', 'tour-booking' ); ?></p>
    <div class="ref"><?php echo esc_html( $booking->booking_ref ); ?></div>
    <table>
      <tr><th><?php _e( 'Tour', 'tour-booking' ); ?></th><td><?php echo esc_html( $booking->tour_name ); ?></td></tr>
      <tr><th><?php _e( 'Ubicación', 'tour-booking' ); ?></th><td><?php echo esc_html( $booking->location ); ?></td></tr>
      <tr><th><?php _e( 'Fecha de salida', 'tour-booking' ); ?></th><td><?php echo esc_html( $booking->departure_date . ' ' . substr( $booking->departure_time, 0, 5 ) ); ?></td></tr>
      <tr><th><?php _e( 'Personas', 'tour-booking' ); ?></th><td><?php echo intval( $booking->num_people ); ?></td></tr>
      <?php if ( $booking->special_requests ) : ?>
      <tr><th><?php _e( 'Solicitudes', 'tour-booking' ); ?></th><td><?php echo esc_html( $booking->special_requests ); ?></td></tr>
      <?php endif; ?>
      <tr class="total"><th><?php _e( 'Total', 'tour-booking' ); ?></th><td>$<?php echo number_format( $booking->total_price, 2 ); ?></td></tr>
    </table>
    <p><?php _e( 'Guarda este email como comprobante. Te esperamos.', 'tour-booking' ); ?></p>
  </div>
  <div class="footer"><?php echo esc_html( $site ); ?> &mdash; <?php echo esc_html( get_bloginfo( 'url' ) ); ?></div>
</div>
</body>
</html>
        <?php
        return ob_get_clean();
    }

    private static function send( $to, $subject, $message ) {
        $headers = array( 'Content-Type: text/html; charset=UTF-8' );
        wp_mail( $to, $subject, $message, $headers );
    }
}
