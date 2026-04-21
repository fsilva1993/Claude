<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap tb-admin">
    <h1><?php _e( 'Tours', 'tour-booking' ); ?>
        <a href="<?php echo esc_url( admin_url( 'admin.php?page=tb-tours&action=new' ) ); ?>" class="page-title-action"><?php _e( 'Añadir Nuevo', 'tour-booking' ); ?></a>
    </h1>

    <?php if ( isset( $_GET['deleted'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p><?php _e( 'Tour eliminado.', 'tour-booking' ); ?></p></div>
    <?php endif; ?>
    <?php if ( isset( $_GET['saved'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p><?php _e( 'Tour guardado.', 'tour-booking' ); ?></p></div>
    <?php endif; ?>

    <?php if ( $tours ) : ?>
    <table class="widefat fixed striped">
        <thead>
            <tr>
                <th><?php _e( 'Nombre', 'tour-booking' ); ?></th>
                <th><?php _e( 'Ubicación', 'tour-booking' ); ?></th>
                <th><?php _e( 'Duración', 'tour-booking' ); ?></th>
                <th><?php _e( 'Precio', 'tour-booking' ); ?></th>
                <th><?php _e( 'Capacidad', 'tour-booking' ); ?></th>
                <th><?php _e( 'Acciones', 'tour-booking' ); ?></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ( $tours as $tour ) : ?>
            <tr>
                <td><strong><?php echo esc_html( $tour->name ); ?></strong></td>
                <td><?php echo esc_html( $tour->location ); ?></td>
                <td><?php echo esc_html( $tour->duration ); ?></td>
                <td>$<?php echo number_format( floatval( $tour->price ), 2 ); ?></td>
                <td><?php echo intval( $tour->max_capacity ); ?></td>
                <td>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=tb-tours&action=edit&id=' . $tour->id ) ); ?>" class="button button-small"><?php _e( 'Editar', 'tour-booking' ); ?></a>
                    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline;">
                        <?php wp_nonce_field( 'tb_delete_tour' ); ?>
                        <input type="hidden" name="action" value="tb_delete_tour">
                        <input type="hidden" name="tour_id" value="<?php echo intval( $tour->id ); ?>">
                        <button type="submit" class="button button-small button-link-delete" onclick="return confirm('<?php esc_attr_e( '¿Eliminar este tour?', 'tour-booking' ); ?>')"><?php _e( 'Eliminar', 'tour-booking' ); ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php else : ?>
        <p><?php _e( 'No hay tours. ', 'tour-booking' ); ?><a href="<?php echo esc_url( admin_url( 'admin.php?page=tb-tours&action=new' ) ); ?>"><?php _e( 'Crea el primero.', 'tour-booking' ); ?></a></p>
    <?php endif; ?>
</div>
