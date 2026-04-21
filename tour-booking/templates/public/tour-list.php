<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="tb-tour-list tb-grid-<?php echo intval( $atts['columns'] ); ?>">
    <?php if ( $tours ) : ?>
        <?php foreach ( $tours as $tour ) : ?>
        <div class="tb-tour-card">
            <?php if ( $tour->image_url ) : ?>
                <div class="tb-tour-image">
                    <img src="<?php echo esc_url( $tour->image_url ); ?>" alt="<?php echo esc_attr( $tour->name ); ?>">
                </div>
            <?php endif; ?>
            <div class="tb-tour-body">
                <h3 class="tb-tour-title"><?php echo esc_html( $tour->name ); ?></h3>
                <div class="tb-tour-meta">
                    <span class="tb-meta-item">&#128205; <?php echo esc_html( $tour->location ); ?></span>
                    <span class="tb-meta-item">&#8987; <?php echo esc_html( $tour->duration ); ?></span>
                    <span class="tb-meta-item tb-price">$<?php echo number_format( floatval( $tour->price ), 2 ); ?> <small><?php _e( '/persona', 'tour-booking' ); ?></small></span>
                </div>
                <div class="tb-tour-description">
                    <?php echo wp_trim_words( wp_strip_all_tags( $tour->description ), 25 ); ?>
                </div>
                <button class="tb-btn tb-btn-primary tb-open-booking"
                        data-tour-id="<?php echo intval( $tour->id ); ?>"
                        data-tour-name="<?php echo esc_attr( $tour->name ); ?>"
                        data-tour-price="<?php echo floatval( $tour->price ); ?>">
                    <?php _e( 'Reservar Ahora', 'tour-booking' ); ?>
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else : ?>
        <p><?php _e( 'No hay tours disponibles en este momento.', 'tour-booking' ); ?></p>
    <?php endif; ?>
</div>

<!-- Modal de Reserva -->
<div id="tb-booking-modal" class="tb-modal" style="display:none;">
    <div class="tb-modal-overlay"></div>
    <div class="tb-modal-content">
        <button class="tb-modal-close">&times;</button>
        <h2 id="tb-modal-title"><?php _e( 'Reservar Tour', 'tour-booking' ); ?></h2>
        <div id="tb-modal-body">
            <?php
            $tours = TB_Tour::get_all();
            include TB_PLUGIN_DIR . 'templates/public/booking-form.php';
            ?>
        </div>
    </div>
</div>
