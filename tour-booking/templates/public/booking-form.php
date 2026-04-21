<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<form id="tb-booking-form" class="tb-form" novalidate>
    <div id="tb-form-message" class="tb-message" style="display:none;"></div>

    <div class="tb-form-group">
        <label for="tb_tour_id"><?php _e( 'Tour *', 'tour-booking' ); ?></label>
        <select id="tb_tour_id" name="tour_id" required>
            <option value=""><?php _e( '— Selecciona un tour —', 'tour-booking' ); ?></option>
            <?php foreach ( $tours as $t ) : ?>
                <option value="<?php echo intval( $t->id ); ?>"
                    data-price="<?php echo floatval( $t->price ); ?>"
                    <?php selected( $tour ? $tour->id : 0, $t->id ); ?>>
                    <?php echo esc_html( $t->name . ' — $' . number_format( $t->price, 2 ) . ' /persona' ); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="tb-form-group">
        <label for="tb_schedule_id"><?php _e( 'Fecha y hora de salida *', 'tour-booking' ); ?></label>
        <select id="tb_schedule_id" name="schedule_id" required>
            <option value=""><?php _e( '— Primero selecciona un tour —', 'tour-booking' ); ?></option>
        </select>
    </div>

    <div class="tb-form-row">
        <div class="tb-form-group">
            <label for="tb_first_name"><?php _e( 'Nombre *', 'tour-booking' ); ?></label>
            <input type="text" id="tb_first_name" name="first_name" required>
        </div>
        <div class="tb-form-group">
            <label for="tb_last_name"><?php _e( 'Apellido *', 'tour-booking' ); ?></label>
            <input type="text" id="tb_last_name" name="last_name" required>
        </div>
    </div>

    <div class="tb-form-row">
        <div class="tb-form-group">
            <label for="tb_email"><?php _e( 'Email *', 'tour-booking' ); ?></label>
            <input type="email" id="tb_email" name="email" required>
        </div>
        <div class="tb-form-group">
            <label for="tb_phone"><?php _e( 'Teléfono *', 'tour-booking' ); ?></label>
            <input type="tel" id="tb_phone" name="phone" required>
        </div>
    </div>

    <div class="tb-form-group">
        <label for="tb_num_people"><?php _e( 'Número de personas *', 'tour-booking' ); ?></label>
        <input type="number" id="tb_num_people" name="num_people" min="1" value="1" required>
        <span class="tb-price-preview"></span>
    </div>

    <div class="tb-form-group">
        <label for="tb_special_requests"><?php _e( 'Solicitudes especiales', 'tour-booking' ); ?></label>
        <textarea id="tb_special_requests" name="special_requests" rows="3" placeholder="<?php esc_attr_e( 'Alergias, necesidades especiales, etc.', 'tour-booking' ); ?>"></textarea>
    </div>

    <div class="tb-total-box" style="display:none;">
        <strong><?php _e( 'Total estimado:', 'tour-booking' ); ?></strong>
        <span class="tb-total-amount">$0.00</span>
    </div>

    <button type="submit" class="tb-btn tb-btn-primary tb-btn-full" id="tb-submit-btn">
        <?php _e( 'Confirmar Reserva', 'tour-booking' ); ?>
    </button>
</form>
