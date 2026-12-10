<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class LensPin_Admin {

    public function __construct() {
        add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
        add_action( 'save_post_lenspin_item', array( $this, 'save_meta' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
        add_filter( 'manage_lenspin_item_posts_columns', array( $this, 'add_columns' ) );
        add_action( 'manage_lenspin_item_posts_custom_column', array( $this, 'render_columns' ), 10, 2 );
        add_filter( 'post_row_actions', array( $this, 'add_duplicate_row_action' ), 10, 2 );
        add_action( 'admin_action_lenspin_duplicate', array( $this, 'handle_duplicate_visual' ) );
    }

    public function enqueue_admin_assets( $hook ) {
        global $post_type;
        if ( 'lenspin_item' !== $post_type ) {
            return;
        }
        if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
            return;
        }

        wp_enqueue_media();
        wp_enqueue_style(
            'lenspin-admin',
            LENSPIN_URL . 'assets/css/lenspin-admin.css',
            array(),
            LENSPIN_VERSION
        );
        wp_enqueue_script(
            'lenspin-admin',
            LENSPIN_URL . 'assets/js/lenspin-admin.js',
            array(),
            LENSPIN_VERSION,
            true
        );
    }

    public function add_meta_boxes() {
        add_meta_box(
            'lenspin_builder_box',
            __( 'LensPin Visual Studio', 'lenspin' ),
            array( $this, 'render_builder_box' ),
            'lenspin_item',
            'normal',
            'high'
        );

        add_meta_box(
            'lenspin_shortcode_box',
            __( 'Embed Anywhere', 'lenspin' ),
            array( $this, 'render_shortcode_box' ),
            'lenspin_item',
            'side',
            'high'
        );

        add_meta_box(
            'lenspin_author_box',
            __( 'Crafted by YashK.Design', 'lenspin' ),
            array( $this, 'render_author_box' ),
            'lenspin_item',
            'side',
            'default'
        );
    }

    public function render_shortcode_box( $post ) {
        $shortcode = '[lenspin id="' . absint( $post->ID ) . '"]';
        ?>
        <p class="lp-side-hint">
            <?php esc_html_e( 'Use the native LensPin Gutenberg block, or copy this shortcode for Elementor, Bricks, or any page:', 'lenspin' ); ?>
        </p>
        <div class="lp-copy-row">
            <input type="text" readonly id="lp-shortcode-input" value="<?php echo esc_attr( $shortcode ); ?>" class="widefat lp-code-input">
            <button type="button" class="button" id="lp-copy-shortcode"><?php esc_html_e( 'Copy', 'lenspin' ); ?></button>
        </div>
        <p class="lp-side-note">
            <?php esc_html_e( 'Assets load only on pages where a LensPin visual is embedded.', 'lenspin' ); ?>
        </p>
        <?php
    }

    public function render_author_box() {
        ?>
        <div class="lp-author-card">
            <p class="lp-author-bio">
                <?php esc_html_e( 'Designed & developed by', 'lenspin' ); ?>
                <strong>Yash Khaire</strong> (<a href="https://yashk.design/lenspin" target="_blank" rel="noopener noreferrer">YashK.Design</a>).
            </p>
            <div class="lp-author-actions">
                <a href="https://paypal.me/yash2k" target="_blank" rel="noopener noreferrer" class="button lp-author-btn">
                    <?php esc_html_e( 'Support via PayPal', 'lenspin' ); ?>
                </a>
                <a href="https://wa.me/919552200427" target="_blank" rel="noopener noreferrer" class="button lp-author-btn">
                    <?php esc_html_e( 'Graphic Design Inquiries', 'lenspin' ); ?>
                </a>
            </div>
            <p class="lp-author-foot">
                <a href="https://yashk.design/lenspin" target="_blank" rel="noopener noreferrer">yashk.design/lenspin</a>
                &middot; +91 95522 00427
            </p>
        </div>
        <?php
    }

    public function render_builder_box( $post ) {
        wp_nonce_field( 'lenspin_save_meta', 'lenspin_nonce' );

        $mode          = get_post_meta( $post->ID, '_lenspin_mode', true ) ?: 'compare';
        $preset        = get_post_meta( $post->ID, '_lenspin_preset', true ) ?: 'minimal-light';
        $max_width     = get_post_meta( $post->ID, '_lenspin_max_width', true );
        $max_width     = ( '' === $max_width ) ? 760 : absint( $max_width );
        $aspect_ratio  = get_post_meta( $post->ID, '_lenspin_aspect_ratio', true ) ?: '16/10';
        $focal_point   = get_post_meta( $post->ID, '_lenspin_focal_point', true ) ?: 'center';
        $align         = get_post_meta( $post->ID, '_lenspin_align', true ) ?: 'center';
        $radius        = get_post_meta( $post->ID, '_lenspin_radius', true );
        $radius        = ( '' === $radius ) ? 14 : absint( $radius );
        $fullscreen    = get_post_meta( $post->ID, '_lenspin_fullscreen', true );
        $fullscreen    = ( '' === $fullscreen ) ? 1 : absint( $fullscreen );
        $caption       = get_post_meta( $post->ID, '_lenspin_caption', true );

        $orientation   = get_post_meta( $post->ID, '_lenspin_orientation', true ) ?: 'horizontal';
        $start_pos     = get_post_meta( $post->ID, '_lenspin_start_pos', true );
        $start_pos     = ( '' === $start_pos ) ? 50 : absint( $start_pos );
        $hover_badges  = ! empty( get_post_meta( $post->ID, '_lenspin_hover_badges', true ) );

        $before_id     = absint( get_post_meta( $post->ID, '_lenspin_before_id', true ) );
        $after_id      = absint( get_post_meta( $post->ID, '_lenspin_after_id', true ) );
        $before_label  = get_post_meta( $post->ID, '_lenspin_before_label', true );
        $before_label  = ( '' === $before_label ) ? 'Before' : $before_label;
        $after_label   = get_post_meta( $post->ID, '_lenspin_after_label', true );
        $after_label   = ( '' === $after_label ) ? 'After' : $after_label;

        $hotspot_img_id = absint( get_post_meta( $post->ID, '_lenspin_hotspot_img_id', true ) );
        $pins_json      = get_post_meta( $post->ID, '_lenspin_pins', true );
        if ( empty( $pins_json ) ) {
            $pins_json = '[]';
        }

        $before_url  = $before_id ? wp_get_attachment_image_url( $before_id, 'large' ) : '';
        $after_url   = $after_id ? wp_get_attachment_image_url( $after_id, 'large' ) : '';
        $hotspot_url = $hotspot_img_id ? wp_get_attachment_image_url( $hotspot_img_id, 'large' ) : '';
        ?>
        <div class="lp-admin-wrap" id="lp-admin-app">
            <div class="lp-admin-topbar">
                <div class="lp-mode-tabs">
                    <label class="lp-mode-tab <?php echo 'compare' === $mode ? 'active' : ''; ?>">
                        <input type="radio" name="lenspin_mode" value="compare" <?php checked( $mode, 'compare' ); ?>>
                        <span><?php esc_html_e( 'Before / After Slider', 'lenspin' ); ?></span>
                    </label>
                    <label class="lp-mode-tab <?php echo 'hotspot' === $mode ? 'active' : ''; ?>">
                        <input type="radio" name="lenspin_mode" value="hotspot" <?php checked( $mode, 'hotspot' ); ?>>
                        <span><?php esc_html_e( 'Interactive Image Hotspots', 'lenspin' ); ?></span>
                    </label>
                </div>

                <div class="lp-global-opts">
                    <label>
                        <span><?php esc_html_e( 'Preset', 'lenspin' ); ?></span>
                        <select name="lenspin_preset">
                            <option value="minimal-light" <?php selected( $preset, 'minimal-light' ); ?>><?php esc_html_e( 'Minimal Light', 'lenspin' ); ?></option>
                            <option value="dark-glass" <?php selected( $preset, 'dark-glass' ); ?>><?php esc_html_e( 'Dark Glass', 'lenspin' ); ?></option>
                            <option value="editorial" <?php selected( $preset, 'editorial' ); ?>><?php esc_html_e( 'Editorial', 'lenspin' ); ?></option>
                        </select>
                    </label>
                </div>
            </div>

            <div class="lp-layout-bar">
                <label>
                    <span><?php esc_html_e( 'Max Width (px)', 'lenspin' ); ?></span>
                    <input type="number" name="lenspin_max_width" value="<?php echo esc_attr( $max_width ); ?>" min="0" max="1800" step="20" class="lp-num-md" title="<?php esc_attr_e( '0 = Full Width', 'lenspin' ); ?>">
                </label>
                <label>
                    <span><?php esc_html_e( 'Ratio', 'lenspin' ); ?></span>
                    <select name="lenspin_aspect_ratio">
                        <option value="auto" <?php selected( $aspect_ratio, 'auto' ); ?>><?php esc_html_e( 'Original', 'lenspin' ); ?></option>
                        <option value="16/9" <?php selected( $aspect_ratio, '16/9' ); ?>>16:9</option>
                        <option value="16/10" <?php selected( $aspect_ratio, '16/10' ); ?>>16:10</option>
                        <option value="4/3" <?php selected( $aspect_ratio, '4/3' ); ?>>4:3</option>
                        <option value="3/2" <?php selected( $aspect_ratio, '3/2' ); ?>>3:2</option>
                        <option value="1/1" <?php selected( $aspect_ratio, '1/1' ); ?>>1:1</option>
                        <option value="4/5" <?php selected( $aspect_ratio, '4/5' ); ?>>4:5</option>
                    </select>
                </label>
                <label>
                    <span><?php esc_html_e( 'Focal Point', 'lenspin' ); ?></span>
                    <select name="lenspin_focal_point">
                        <option value="top" <?php selected( $focal_point, 'top' ); ?>><?php esc_html_e( 'Top (Portraits)', 'lenspin' ); ?></option>
                        <option value="center" <?php selected( $focal_point, 'center' ); ?>><?php esc_html_e( 'Center', 'lenspin' ); ?></option>
                        <option value="bottom" <?php selected( $focal_point, 'bottom' ); ?>><?php esc_html_e( 'Bottom', 'lenspin' ); ?></option>
                    </select>
                </label>
                <label>
                    <span><?php esc_html_e( 'Align', 'lenspin' ); ?></span>
                    <select name="lenspin_align">
                        <option value="center" <?php selected( $align, 'center' ); ?>><?php esc_html_e( 'Center', 'lenspin' ); ?></option>
                        <option value="left" <?php selected( $align, 'left' ); ?>><?php esc_html_e( 'Left', 'lenspin' ); ?></option>
                        <option value="right" <?php selected( $align, 'right' ); ?>><?php esc_html_e( 'Right', 'lenspin' ); ?></option>
                    </select>
                </label>
                <label>
                    <span><?php esc_html_e( 'Radius (px)', 'lenspin' ); ?></span>
                    <input type="number" name="lenspin_radius" value="<?php echo esc_attr( $radius ); ?>" min="0" max="48" class="lp-num-sm">
                </label>
            </div>

            <!-- PANEL 1: Before / After Comparison -->
            <div class="lp-panel <?php echo 'compare' === $mode ? 'active' : ''; ?>" id="lp-panel-compare">
                <div class="lp-grid-2">
                    <div class="lp-card">
                        <h4><?php esc_html_e( 'Before Image', 'lenspin' ); ?></h4>
                        <input type="hidden" name="lenspin_before_id" id="lp-before-id" value="<?php echo esc_attr( $before_id ); ?>">
                        <div class="lp-media-preview" id="lp-before-preview">
                            <?php if ( $before_url ) : ?>
                                <img src="<?php echo esc_url( $before_url ); ?>" alt="">
                            <?php else : ?>
                                <span><?php esc_html_e( 'No image selected', 'lenspin' ); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="lp-btn-row">
                            <button type="button" class="button button-primary lp-pick-img" data-target="before"><?php esc_html_e( 'Select Before Image', 'lenspin' ); ?></button>
                            <button type="button" class="button lp-clear-img" data-target="before"><?php esc_html_e( 'Clear', 'lenspin' ); ?></button>
                        </div>
                        <label class="lp-field">
                            <span><?php esc_html_e( 'Before Badge Label', 'lenspin' ); ?></span>
                            <input type="text" name="lenspin_before_label" value="<?php echo esc_attr( $before_label ); ?>" placeholder="Before">
                        </label>
                    </div>

                    <div class="lp-card">
                        <h4><?php esc_html_e( 'After Image', 'lenspin' ); ?></h4>
                        <input type="hidden" name="lenspin_after_id" id="lp-after-id" value="<?php echo esc_attr( $after_id ); ?>">
                        <div class="lp-media-preview" id="lp-after-preview">
                            <?php if ( $after_url ) : ?>
                                <img src="<?php echo esc_url( $after_url ); ?>" alt="">
                            <?php else : ?>
                                <span><?php esc_html_e( 'No image selected', 'lenspin' ); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="lp-btn-row">
                            <button type="button" class="button button-primary lp-pick-img" data-target="after"><?php esc_html_e( 'Select After Image', 'lenspin' ); ?></button>
                            <button type="button" class="button lp-clear-img" data-target="after"><?php esc_html_e( 'Clear', 'lenspin' ); ?></button>
                        </div>
                        <label class="lp-field">
                            <span><?php esc_html_e( 'After Badge Label', 'lenspin' ); ?></span>
                            <input type="text" name="lenspin_after_label" value="<?php echo esc_attr( $after_label ); ?>" placeholder="After">
                        </label>
                    </div>
                </div>

                <div class="lp-card lp-mt">
                    <div class="lp-grid-2">
                        <label class="lp-field">
                            <span><?php esc_html_e( 'Slider Orientation', 'lenspin' ); ?></span>
                            <select name="lenspin_orientation">
                                <option value="horizontal" <?php selected( $orientation, 'horizontal' ); ?>><?php esc_html_e( 'Horizontal (Left / Right)', 'lenspin' ); ?></option>
                                <option value="vertical" <?php selected( $orientation, 'vertical' ); ?>><?php esc_html_e( 'Vertical (Top / Bottom)', 'lenspin' ); ?></option>
                            </select>
                        </label>
                        <label class="lp-field">
                            <span><?php esc_html_e( 'Initial Divider Position', 'lenspin' ); ?> (<span id="lp-pos-val"><?php echo esc_html( $start_pos ); ?></span>%)</span>
                            <input type="range" name="lenspin_start_pos" id="lp-start-pos" min="5" max="95" value="<?php echo esc_attr( $start_pos ); ?>">
                        </label>
                    </div>

                    <div class="lp-toggles-row">
                        <label class="lp-check">
                            <input type="checkbox" name="lenspin_hover_badges" value="1" <?php checked( $hover_badges ); ?>>
                            <span><?php esc_html_e( 'Show Before/After badges on hover only', 'lenspin' ); ?></span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- PANEL 2: Interactive Image Hotspots -->
            <div class="lp-panel <?php echo 'hotspot' === $mode ? 'active' : ''; ?>" id="lp-panel-hotspot">
                <input type="hidden" name="lenspin_hotspot_img_id" id="lp-hotspot-id" value="<?php echo esc_attr( $hotspot_img_id ); ?>">
                <input type="hidden" name="lenspin_pins" id="lp-pins-input" value="<?php echo esc_attr( $pins_json ); ?>">

                <div class="lp-hotspot-layout">
                    <div class="lp-card">
                        <div class="lp-card-head">
                            <h4><?php esc_html_e( 'Visual Pin Canvas', 'lenspin' ); ?></h4>
                            <button type="button" class="button button-primary lp-pick-img" data-target="hotspot"><?php esc_html_e( 'Select Base Image', 'lenspin' ); ?></button>
                        </div>
                        <p class="lp-hint">
                            <?php esc_html_e( 'Click anywhere on the image to drop a pin. Drag any existing pin to reposition it.', 'lenspin' ); ?>
                        </p>

                        <div class="lp-pin-stage" id="lp-pin-stage">
                            <?php if ( $hotspot_url ) : ?>
                                <img src="<?php echo esc_url( $hotspot_url ); ?>" id="lp-hotspot-img" alt="">
                            <?php else : ?>
                                <div class="lp-empty-stage" id="lp-empty-stage"><?php esc_html_e( 'Select an image to start placing interactive pins', 'lenspin' ); ?></div>
                            <?php endif; ?>
                            <div class="lp-pin-layer" id="lp-pin-layer"></div>
                        </div>
                    </div>

                    <div class="lp-card">
                        <h4><?php esc_html_e( 'Pin Inspector', 'lenspin' ); ?></h4>
                        <div id="lp-pin-editor-empty" class="lp-hint"><?php esc_html_e( 'Click on the image to add a pin, or select an existing pin to edit.', 'lenspin' ); ?></div>
                        <div id="lp-pin-editor" class="lp-hidden">
                            <div class="lp-coords"><?php esc_html_e( 'Position:', 'lenspin' ); ?> <strong id="lp-pin-xy">50%, 50%</strong></div>
                            <label class="lp-field">
                                <span><?php esc_html_e( 'Pin Title', 'lenspin' ); ?></span>
                                <input type="text" id="lp-pin-title" placeholder="<?php esc_attr_e( 'e.g. Solid Oak Frame', 'lenspin' ); ?>">
                            </label>
                            <label class="lp-field">
                                <span><?php esc_html_e( 'Description', 'lenspin' ); ?></span>
                                <textarea id="lp-pin-desc" rows="3" placeholder="<?php esc_attr_e( 'Short highlight or detail...', 'lenspin' ); ?>"></textarea>
                            </label>
                            <label class="lp-field">
                                <span><?php esc_html_e( 'Optional Link URL', 'lenspin' ); ?></span>
                                <input type="url" id="lp-pin-url" placeholder="https://...">
                            </label>
                            <label class="lp-field">
                                <span><?php esc_html_e( 'Button Text', 'lenspin' ); ?></span>
                                <input type="text" id="lp-pin-btn" placeholder="<?php esc_attr_e( 'Learn more', 'lenspin' ); ?>">
                            </label>
                            <button type="button" class="button lp-btn-danger lp-mt-sm" id="lp-delete-pin"><?php esc_html_e( 'Delete Pin', 'lenspin' ); ?></button>
                        </div>

                        <div class="lp-pin-list-wrap">
                            <h4 class="lp-mt-md"><?php esc_html_e( 'All Pins', 'lenspin' ); ?> (<span id="lp-pin-count">0</span>)</h4>
                            <div id="lp-pin-list" class="lp-pin-list"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Global Footer -->
            <div class="lp-card lp-mt">
                <div class="lp-grid-2 lp-align-end">
                    <label class="lp-field lp-mt-0">
                        <span><?php esc_html_e( 'Optional Editorial Caption Strip', 'lenspin' ); ?></span>
                        <input type="text" name="lenspin_caption" value="<?php echo esc_attr( $caption ); ?>" placeholder="<?php esc_attr_e( 'e.g. Color Grading & Retouch · Sony A7IV', 'lenspin' ); ?>">
                    </label>
                    <div class="lp-pad-b">
                        <label class="lp-check">
                            <input type="checkbox" name="lenspin_fullscreen" value="1" <?php checked( $fullscreen, 1 ); ?>>
                            <span><?php esc_html_e( 'Enable Fullscreen Inspect button (bottom-right)', 'lenspin' ); ?></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    public function save_meta( $post_id ) {
        if ( ! isset( $_POST['lenspin_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lenspin_nonce'] ) ), 'lenspin_save_meta' ) ) {
            return;
        }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $mode         = isset( $_POST['lenspin_mode'] ) && 'hotspot' === $_POST['lenspin_mode'] ? 'hotspot' : 'compare';
        $presets      = array( 'minimal-light', 'dark-glass', 'editorial' );
        $preset       = isset( $_POST['lenspin_preset'] ) && in_array( $_POST['lenspin_preset'], $presets, true ) ? sanitize_text_field( wp_unslash( $_POST['lenspin_preset'] ) ) : 'minimal-light';
        $max_width    = isset( $_POST['lenspin_max_width'] ) ? min( 1800, absint( $_POST['lenspin_max_width'] ) ) : 760;
        $ratios       = array( 'auto', '16/9', '16/10', '4/3', '3/2', '1/1', '4/5' );
        $aspect_ratio = isset( $_POST['lenspin_aspect_ratio'] ) && in_array( $_POST['lenspin_aspect_ratio'], $ratios, true ) ? sanitize_text_field( wp_unslash( $_POST['lenspin_aspect_ratio'] ) ) : '16/10';
        $focals       = array( 'top', 'center', 'bottom' );
        $focal_point  = isset( $_POST['lenspin_focal_point'] ) && in_array( $_POST['lenspin_focal_point'], $focals, true ) ? sanitize_text_field( wp_unslash( $_POST['lenspin_focal_point'] ) ) : 'center';
        $aligns       = array( 'center', 'left', 'right' );
        $align        = isset( $_POST['lenspin_align'] ) && in_array( $_POST['lenspin_align'], $aligns, true ) ? sanitize_text_field( wp_unslash( $_POST['lenspin_align'] ) ) : 'center';
        $radius       = isset( $_POST['lenspin_radius'] ) ? min( 48, absint( $_POST['lenspin_radius'] ) ) : 14;
        $orientation  = isset( $_POST['lenspin_orientation'] ) && 'vertical' === $_POST['lenspin_orientation'] ? 'vertical' : 'horizontal';
        $start_pos    = isset( $_POST['lenspin_start_pos'] ) ? min( 95, max( 5, absint( $_POST['lenspin_start_pos'] ) ) ) : 50;

        update_post_meta( $post_id, '_lenspin_mode', $mode );
        update_post_meta( $post_id, '_lenspin_preset', $preset );
        update_post_meta( $post_id, '_lenspin_max_width', $max_width );
        update_post_meta( $post_id, '_lenspin_aspect_ratio', $aspect_ratio );
        update_post_meta( $post_id, '_lenspin_focal_point', $focal_point );
        update_post_meta( $post_id, '_lenspin_align', $align );
        update_post_meta( $post_id, '_lenspin_radius', $radius );
        update_post_meta( $post_id, '_lenspin_orientation', $orientation );
        update_post_meta( $post_id, '_lenspin_start_pos', $start_pos );
        update_post_meta( $post_id, '_lenspin_hover_badges', ! empty( $_POST['lenspin_hover_badges'] ) ? 1 : 0 );
        update_post_meta( $post_id, '_lenspin_fullscreen', ! empty( $_POST['lenspin_fullscreen'] ) ? 1 : 0 );
        update_post_meta( $post_id, '_lenspin_caption', isset( $_POST['lenspin_caption'] ) ? sanitize_text_field( wp_unslash( $_POST['lenspin_caption'] ) ) : '' );

        update_post_meta( $post_id, '_lenspin_before_id', isset( $_POST['lenspin_before_id'] ) ? absint( $_POST['lenspin_before_id'] ) : 0 );
        update_post_meta( $post_id, '_lenspin_after_id', isset( $_POST['lenspin_after_id'] ) ? absint( $_POST['lenspin_after_id'] ) : 0 );
        update_post_meta( $post_id, '_lenspin_before_label', isset( $_POST['lenspin_before_label'] ) ? sanitize_text_field( wp_unslash( $_POST['lenspin_before_label'] ) ) : '' );
        update_post_meta( $post_id, '_lenspin_after_label', isset( $_POST['lenspin_after_label'] ) ? sanitize_text_field( wp_unslash( $_POST['lenspin_after_label'] ) ) : '' );
        update_post_meta( $post_id, '_lenspin_hotspot_img_id', isset( $_POST['lenspin_hotspot_img_id'] ) ? absint( $_POST['lenspin_hotspot_img_id'] ) : 0 );

        $clean_pins = array();
        if ( isset( $_POST['lenspin_pins'] ) ) {
            // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
            $decoded = json_decode( wp_unslash( $_POST['lenspin_pins'] ), true );
            if ( is_array( $decoded ) ) {
                foreach ( $decoded as $pin ) {
                    if ( ! is_array( $pin ) ) {
                        continue;
                    }
                    $clean_pins[] = array(
                        'x'     => isset( $pin['x'] ) ? round( min( 100, max( 0, floatval( $pin['x'] ) ) ), 2 ) : 50,
                        'y'     => isset( $pin['y'] ) ? round( min( 100, max( 0, floatval( $pin['y'] ) ) ), 2 ) : 50,
                        'title' => isset( $pin['title'] ) ? sanitize_text_field( $pin['title'] ) : '',
                        'desc'  => isset( $pin['desc'] ) ? sanitize_textarea_field( $pin['desc'] ) : '',
                        'url'   => isset( $pin['url'] ) ? esc_url_raw( $pin['url'] ) : '',
                        'btn'   => isset( $pin['btn'] ) ? sanitize_text_field( $pin['btn'] ) : '',
                    );
                }
            }
        }
        update_post_meta( $post_id, '_lenspin_pins', wp_json_encode( $clean_pins ) );
    }

    public function add_columns( $columns ) {
        $new = array();
        foreach ( $columns as $k => $v ) {
            $new[ $k ] = $v;
            if ( 'title' === $k ) {
                $new['lenspin_type']      = __( 'Type', 'lenspin' );
                $new['lenspin_shortcode'] = __( 'Shortcode', 'lenspin' );
            }
        }
        return $new;
    }

    public function render_columns( $column, $post_id ) {
        if ( 'lenspin_type' === $column ) {
            $mode = get_post_meta( $post_id, '_lenspin_mode', true ) ?: 'compare';
            echo 'hotspot' === $mode ? esc_html__( 'Image Hotspots', 'lenspin' ) : esc_html__( 'Before / After Slider', 'lenspin' );
        }
        if ( 'lenspin_shortcode' === $column ) {
            echo '<code>[lenspin id="' . absint( $post_id ) . '"]</code>';
        }
    }

    public function add_duplicate_row_action( $actions, $post ) {
        if ( 'lenspin_item' !== $post->post_type || ! current_user_can( 'edit_posts' ) ) {
            return $actions;
        }
        $url = wp_nonce_url(
            admin_url( 'admin.php?action=lenspin_duplicate&post=' . absint( $post->ID ) ),
            'lenspin_duplicate_' . absint( $post->ID )
        );
        $actions['lenspin_duplicate'] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Duplicate', 'lenspin' ) . '</a>';
        return $actions;
    }

    public function handle_duplicate_visual() {
        $post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
        if ( ! $post_id || ! current_user_can( 'edit_posts' ) ) {
            wp_die( esc_html__( 'Permission denied.', 'lenspin' ) );
        }
        check_admin_referer( 'lenspin_duplicate_' . $post_id );

        $orig = get_post( $post_id );
        if ( ! $orig || 'lenspin_item' !== $orig->post_type ) {
            wp_safe_redirect( admin_url( 'edit.php?post_type=lenspin_item' ) );
            exit;
        }

        $new_id = wp_insert_post( array(
            'post_type'   => 'lenspin_item',
            'post_title'  => $orig->post_title . ' ' . __( '(Copy)', 'lenspin' ),
            'post_status' => 'draft',
        ) );

        if ( $new_id && ! is_wp_error( $new_id ) ) {
            $meta = get_post_meta( $post_id );
            foreach ( $meta as $key => $values ) {
                if ( 0 !== strpos( $key, '_lenspin_' ) ) {
                    continue;
                }
                foreach ( $values as $val ) {
                    update_post_meta( $new_id, $key, maybe_unserialize( $val ) );
                }
            }
            wp_safe_redirect( admin_url( 'post.php?action=edit&post=' . absint( $new_id ) ) );
            exit;
        }

        wp_safe_redirect( admin_url( 'edit.php?post_type=lenspin_item' ) );
        exit;
    }
}
