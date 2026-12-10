<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class LensPin_Render {

    public function __construct() {
        add_shortcode( 'lenspin', array( $this, 'render_shortcode' ) );
    }

    public function render_shortcode( $atts ) {
        $atts = shortcode_atts( array(
            'id' => 0,
        ), $atts, 'lenspin' );

        return self::render_visual( absint( $atts['id'] ) );
    }

    public static function render_block( $attributes ) {
        $id = isset( $attributes['id'] ) ? absint( $attributes['id'] ) : 0;
        if ( ! $id ) {
            return '<div class="lp-placeholder">' . esc_html__( 'Select a LensPin visual from the block inspector.', 'lenspin' ) . '</div>';
        }
        return self::render_visual( $id );
    }

    public static function render_visual( $post_id ) {
        if ( ! $post_id || 'lenspin_item' !== get_post_type( $post_id ) ) {
            return '';
        }

        wp_enqueue_style( 'lenspin-frontend' );
        wp_enqueue_script( 'lenspin-frontend' );

        $mode         = get_post_meta( $post_id, '_lenspin_mode', true ) ?: 'compare';
        $preset       = get_post_meta( $post_id, '_lenspin_preset', true ) ?: 'minimal-light';
        $max_width    = get_post_meta( $post_id, '_lenspin_max_width', true );
        $max_width    = ( '' === $max_width ) ? 760 : absint( $max_width );
        $aspect_ratio = get_post_meta( $post_id, '_lenspin_aspect_ratio', true ) ?: '16/10';
        $focal_point  = get_post_meta( $post_id, '_lenspin_focal_point', true ) ?: 'center';
        $align        = get_post_meta( $post_id, '_lenspin_align', true ) ?: 'center';
        $radius       = get_post_meta( $post_id, '_lenspin_radius', true );
        $radius       = ( '' === $radius ) ? 14 : absint( $radius );
        $fullscreen   = get_post_meta( $post_id, '_lenspin_fullscreen', true );
        $fullscreen   = ( '' === $fullscreen ) ? 1 : absint( $fullscreen );
        $caption      = get_post_meta( $post_id, '_lenspin_caption', true );

        $focal_css = '50% 50%';
        if ( 'top' === $focal_point ) {
            $focal_css = '50% 15%';
        } elseif ( 'bottom' === $focal_point ) {
            $focal_css = '50% 85%';
        }

        $figure_style = array(
            '--lp-radius:' . $radius . 'px',
            '--lp-focal:' . $focal_css,
        );
        if ( $max_width > 0 ) {
            $figure_style[] = 'max-width:' . $max_width . 'px';
        }
        if ( 'auto' !== $aspect_ratio ) {
            $figure_style[] = '--lp-ratio:' . $aspect_ratio;
        }

        $opts = array(
            'aspect_ratio' => $aspect_ratio,
            'fullscreen'   => ( 1 === $fullscreen ),
        );

        ob_start();
        ?>
        <figure class="lp-figure lp-preset-<?php echo esc_attr( $preset ); ?> lp-align-<?php echo esc_attr( $align ); ?>" style="<?php echo esc_attr( implode( ';', $figure_style ) . ';' ); ?>">
            <?php
            if ( 'hotspot' === $mode ) {
                self::output_hotspot_stage( $post_id, $opts );
            } else {
                self::output_compare_stage( $post_id, $opts );
            }
            ?>
            <?php if ( ! empty( $caption ) ) : ?>
                <figcaption class="lp-caption"><?php echo esc_html( $caption ); ?></figcaption>
            <?php endif; ?>
        </figure>
        <?php
        return ob_get_clean();
    }

    private static function output_fullscreen_btn() {
        ?>
        <button type="button" class="lp-fs-btn" data-lp-fs aria-label="<?php esc_attr_e( 'Toggle fullscreen view', 'lenspin' ); ?>" title="<?php esc_attr_e( 'Fullscreen', 'lenspin' ); ?>">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
        </button>
        <?php
    }

    private static function output_compare_stage( $post_id, $opts ) {
        $before_id    = absint( get_post_meta( $post_id, '_lenspin_before_id', true ) );
        $after_id     = absint( get_post_meta( $post_id, '_lenspin_after_id', true ) );
        $before_url   = $before_id ? wp_get_attachment_image_url( $before_id, 'full' ) : '';
        $after_url    = $after_id ? wp_get_attachment_image_url( $after_id, 'full' ) : '';
        $before_alt   = $before_id ? get_post_meta( $before_id, '_wp_attachment_image_alt', true ) : 'Before';
        $after_alt    = $after_id ? get_post_meta( $after_id, '_wp_attachment_image_alt', true ) : 'After';
        $before_label = get_post_meta( $post_id, '_lenspin_before_label', true );
        $after_label  = get_post_meta( $post_id, '_lenspin_after_label', true );
        $orientation  = get_post_meta( $post_id, '_lenspin_orientation', true ) ?: 'horizontal';
        $start_pos    = get_post_meta( $post_id, '_lenspin_start_pos', true );
        $start_pos    = ( '' === $start_pos ) ? 50 : absint( $start_pos );
        $hover_badges = ! empty( get_post_meta( $post_id, '_lenspin_hover_badges', true ) );

        if ( ! $before_url || ! $after_url ) {
            ?>
            <div class="lp-placeholder"><?php esc_html_e( 'Please select both Before and After images in LensPin.', 'lenspin' ); ?></div>
            <?php
            return;
        }

        $classes = array( 'lp-compare', 'lp-dir-' . $orientation );
        if ( 'auto' !== $opts['aspect_ratio'] ) {
            $classes[] = 'lp-has-ratio';
        }
        if ( $hover_badges ) {
            $classes[] = 'lp-badges-hover';
        }
        ?>
        <div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
             data-lp-compare
             data-orientation="<?php echo esc_attr( $orientation ); ?>"
             data-start="<?php echo esc_attr( $start_pos ); ?>"
             style="--lp-pos:<?php echo esc_attr( $start_pos ); ?>%;">

            <div class="lp-media-clip">
                <img class="lp-img lp-img-after" src="<?php echo esc_url( $after_url ); ?>" alt="<?php echo esc_attr( $after_alt ); ?>" draggable="false" loading="lazy">

                <div class="lp-before-wrap">
                    <img class="lp-img lp-img-before" src="<?php echo esc_url( $before_url ); ?>" alt="<?php echo esc_attr( $before_alt ); ?>" draggable="false" loading="lazy">
                </div>

                <?php if ( ! empty( $before_label ) ) : ?>
                    <span class="lp-badge lp-badge-before"><?php echo esc_html( $before_label ); ?></span>
                <?php endif; ?>

                <?php if ( ! empty( $after_label ) ) : ?>
                    <span class="lp-badge lp-badge-after"><?php echo esc_html( $after_label ); ?></span>
                <?php endif; ?>

                <div class="lp-divider" role="slider" tabindex="0"
                     aria-label="<?php esc_attr_e( 'Image comparison slider — double click to reset', 'lenspin' ); ?>"
                     aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr( $start_pos ); ?>">
                    <span class="lp-handle" aria-hidden="true">
                        <?php if ( 'vertical' === $orientation ) : ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="7 15 12 20 17 15"/><polyline points="7 9 12 4 17 9"/></svg>
                        <?php else : ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 7 4 12 9 17"/><polyline points="15 7 20 12 15 17"/></svg>
                        <?php endif; ?>
                    </span>
                </div>

                <?php if ( $opts['fullscreen'] ) : ?>
                    <?php self::output_fullscreen_btn(); ?>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }

    private static function output_hotspot_stage( $post_id, $opts ) {
        $img_id   = absint( get_post_meta( $post_id, '_lenspin_hotspot_img_id', true ) );
        $img_url  = $img_id ? wp_get_attachment_image_url( $img_id, 'full' ) : '';
        $img_alt  = $img_id ? get_post_meta( $img_id, '_wp_attachment_image_alt', true ) : get_the_title( $post_id );
        $raw_pins = get_post_meta( $post_id, '_lenspin_pins', true );
        $pins     = json_decode( $raw_pins, true );
        if ( ! is_array( $pins ) ) {
            $pins = array();
        }

        if ( ! $img_url ) {
            ?>
            <div class="lp-placeholder"><?php esc_html_e( 'Please select a base image for your LensPin hotspots.', 'lenspin' ); ?></div>
            <?php
            return;
        }

        $ratio_class = ( 'auto' !== $opts['aspect_ratio'] ) ? ' lp-has-ratio' : '';
        ?>
        <div class="lp-hotspot<?php echo esc_attr( $ratio_class ); ?>" data-lp-hotspot>
            <div class="lp-media-clip">
                <img class="lp-img" src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>" loading="lazy">
                <?php if ( $opts['fullscreen'] ) : ?>
                    <?php self::output_fullscreen_btn(); ?>
                <?php endif; ?>
            </div>

            <?php foreach ( $pins as $i => $pin ) :
                $x     = isset( $pin['x'] ) ? floatval( $pin['x'] ) : 50;
                $y     = isset( $pin['y'] ) ? floatval( $pin['y'] ) : 50;
                $title = isset( $pin['title'] ) ? $pin['title'] : '';
                $desc  = isset( $pin['desc'] ) ? $pin['desc'] : '';
                $url   = isset( $pin['url'] ) ? $pin['url'] : '';
                $btn   = ! empty( $pin['btn'] ) ? $pin['btn'] : __( 'Learn more', 'lenspin' );
                $align = ( $x > 65 ) ? 'lp-pop-left' : ( ( $x < 35 ) ? 'lp-pop-right' : 'lp-pop-center' );
                $vert  = ( $y < 38 ) ? 'lp-pop-bottom' : 'lp-pop-top';
                ?>
                <div class="lp-pin-wrap" style="left:<?php echo esc_attr( $x ); ?>%;top:<?php echo esc_attr( $y ); ?>%;">
                    <button type="button" class="lp-pin-dot" aria-expanded="false" aria-label="<?php echo esc_attr( $title ?: 'Hotspot ' . ( $i + 1 ) ); ?>">
                        <span class="lp-pin-pulse"></span>
                        <span class="lp-pin-core"></span>
                    </button>

                    <div class="lp-popover <?php echo esc_attr( $align . ' ' . $vert ); ?>" role="dialog" hidden>
                        <div class="lp-pop-body">
                            <?php if ( $title ) : ?>
                                <strong class="lp-pop-title"><?php echo esc_html( $title ); ?></strong>
                            <?php endif; ?>
                            <?php if ( $desc ) : ?>
                                <p class="lp-pop-desc"><?php echo esc_html( $desc ); ?></p>
                            <?php endif; ?>
                            <?php if ( $url ) : ?>
                                <a class="lp-pop-link" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $btn ); ?> &rarr;</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="lp-mobile-card" data-lp-mobile-card hidden></div>
        </div>
        <?php
    }
}
