<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap tb-admin">
    <h1><?php echo $tour ? esc_html__( 'Editar Tour', 'tour-booking' ) : esc_html__( 'Nuevo Tour', 'tour-booking' ); ?></h1>

    <?php if ( isset( $_GET['saved'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p><?php _e( 'Tour guardado correctamente.', 'tour-booking' ); ?></p></div>
    <?php endif; ?>
    <?php if ( isset( $_GET['schedule_added'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p><?php _e( 'Horario añadido.', 'tour-booking' ); ?></p></div>
    <?php endif; ?>

    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        <?php wp_nonce_field( 'tb_save_tour' ); ?>
        <input type="hidden" name="action" value="tb_save_tour">
        <?php if ( $tour ) : ?>
            <input type="hidden" name="tour_id" value="<?php echo intval( $tour->id ); ?>">
        <?php endif; ?>

        <table class="form-table">
            <tr>
                <th><label for="name"><?php _e( 'Nombre del Tour *', 'tour-booking' ); ?></label></th>
                <td><input type="text" id="name" name="name" class="regular-text" value="<?php echo esc_attr( $tour->name ?? '' ); ?>" required></td>
            </tr>
            <tr>
                <th><label for="location"><?php _e( 'Ubicación *', 'tour-booking' ); ?></label></th>
                <td><input type="text" id="location" name="location" class="regular-text" value="<?php echo esc_attr( $tour->location ?? '' ); ?>" required></td>
            </tr>
            <tr>
                <th><label for="duration"><?php _e( 'Duración *', 'tour-booking' ); ?></label></th>
                <td><input type="text" id="duration" name="duration" class="regular-text" placeholder="ej. 3 horas" value="<?php echo esc_attr( $tour->duration ?? '' ); ?>" required></td>
            </tr>
            <tr>
                <th><label for="price"><?php _e( 'Precio por persona ($) *', 'tour-booking' ); ?></label></th>
                <td><input type="number" id="price" name="price" step="0.01" min="0" class="small-text" value="<?php echo esc_attr( $tour->price ?? '0' ); ?>" required></td>
            </tr>
            <tr>
                <th><label for="max_capacity"><?php _e( 'Capacidad máxima *', 'tour-booking' ); ?></label></th>
                <td><input type="number" id="max_capacity" name="max_capacity" min="1" class="small-text" value="<?php echo esc_attr( $tour->max_capacity ?? '10' ); ?>" required></td>
            </tr>
            <tr>
                <th><label for="image_url"><?php _e( 'URL de imagen', 'tour-booking' ); ?></label></th>
                <td><input type="url" id="image_url" name="image_url" class="large-text" value="<?php echo esc_attr( $tour->image_url ?? '' ); ?>"></td>
            </tr>
            <?php if ( $tour ) : ?>
            <tr>
                <th><label for="status"><?php _e( 'Estado', 'tour-booking' ); ?></label></th>
                <td>
                    <select id="status" name="status">
                        <option value="active" <?php selected( $tour->status, 'active' ); ?>><?php _e( 'Activo', 'tour-booking' ); ?></option>
                        <option value="inactive" <?php selected( $tour->status, 'inactive' ); ?>><?php _e( 'Inactivo', 'tour-booking' ); ?></option>
                    </select>
                </td>
            </tr>
            <?php endif; ?>
            <tr>
                <th><label for="description"><?php _e( 'Descripción *', 'tour-booking' ); ?></label></th>
                <td><?php wp_editor( $tour->description ?? '', 'description', array( 'textarea_rows' => 8, 'media_buttons' => false ) ); ?></td>
            </tr>
        </table>

        <?php submit_button( $tour ? __( 'Actualizar Tour', 'tour-booking' ) : __( 'Crear Tour', 'tour-booking' ) ); ?>
    </form>

    <?php if ( $tour ) : ?>
    <hr>
    <h2><?php _e( 'Horarios / Salidas', 'tour-booking' ); ?></h2>

    <?php if ( $schedules ) : ?>
    <table class="widefat fixed striped" style="margin-bottom:20px;">
        <thead>
            <tr>
                <th><?php _e( 'Fecha', 'tour-booking' ); ?></th>
                <th><?php _e( 'Hora', 'tour-booking' ); ?></th>
                <th><?php _e( 'Lugares disponibles', 'tour-booking' ); ?></th>
                <th><?php _e( 'Estado', 'tour-booking' ); ?></th>
                <th><?php _e( 'Acción', 'tour-booking' ); ?></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ( $schedules as $s ) : ?>
            <tr>
                <td><?php echo esc_html( $s->departure_date ); ?></td>
                <td><?php echo esc_html( $s->departure_time ); ?></td>
                <td><?php echo intval( $s->available_spots ); ?></td>
                <td><?php echo esc_html( $s->status ); ?></td>
                <td>
                    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline;">
                        <?php wp_nonce_field( 'tb_delete_schedule' ); ?>
                        <input type="hidden" name="action" value="tb_delete_schedule">
                        <input type="hidden" name="schedule_id" value="<?php echo intval( $s->id ); ?>">
                        <input type="hidden" name="tour_id" value="<?php echo intval( $tour->id ); ?>">
                        <button type="submit" class="button button-small button-link-delete" onclick="return confirm('<?php esc_attr_e( '¿Eliminar este horario?', 'tour-booking' ); ?>')"><?php _e( 'Eliminar', 'tour-booking' ); ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php else : ?>
        <p><?php _e( 'No hay horarios configurados.', 'tour-booking' ); ?></p>
    <?php endif; ?>

    <h3><?php _e( 'Añadir Horario', 'tour-booking' ); ?></h3>
    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        <?php wp_nonce_field( 'tb_add_schedule' ); ?>
        <input type="hidden" name="action" value="tb_add_schedule">
        <input type="hidden" name="tour_id" value="<?php echo intval( $tour->id ); ?>">
        <table class="form-table">
            <tr>
                <th><label><?php _e( 'Fecha de salida', 'tour-booking' ); ?></label></th>
                <td><input type="date" name="departure_date" required min="<?php echo date( 'Y-m-d' ); ?>"></td>
            </tr>
            <tr>
                <th><label><?php _e( 'Hora de salida', 'tour-booking' ); ?></label></th>
                <td><input type="time" name="departure_time" required value="09:00"></td>
            </tr>
            <tr>
                <th><label><?php _e( 'Lugares disponibles', 'tour-booking' ); ?></label></th>
                <td><input type="number" name="available_spots" min="1" value="<?php echo intval( $tour->max_capacity ); ?>" class="small-text" required></td>
            </tr>
        </table>
        <?php submit_button( __( 'Añadir Horario', 'tour-booking' ), 'secondary' ); ?>
    </form>

    <p><a href="<?php echo esc_url( admin_url( 'admin.php?page=tb-tours' ) ); ?>">&larr; <?php _e( 'Volver a Tours', 'tour-booking' ); ?></a></p>
    <?php endif; ?>
</div>
