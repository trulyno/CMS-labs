<?php
/**
 * Plugin Name: USM Notes
 * Description: Adds a Notes section to the site with priorities and a reminder date.
 * Version:     1.0.0
 * Author:      Daniel Petrov
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function usm_register_notes_cpt() {
    $labels = array(
        'name'               => 'Notes',
        'singular_name'      => 'Note',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Note',
        'edit_item'          => 'Edit Note',
        'new_item'           => 'New Note',
        'view_item'          => 'View Note',
        'search_items'       => 'Search Notes',
        'not_found'          => 'No notes found',
        'not_found_in_trash' => 'No notes found in Trash',
        'menu_name'          => 'Notes',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-clipboard',
        'supports'           => array( 'title', 'editor' ),
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'notes' ),
    );

    register_post_type( 'usm_note', $args );
}
add_action( 'init', 'usm_register_notes_cpt' );

function usm_register_priority_taxonomy() {
    $labels = array(
        'name'              => 'Priorities',
        'singular_name'     => 'Priority',
        'search_items'      => 'Search Priorities',
        'all_items'         => 'All Priorities',
        'parent_item'       => 'Parent Priority',
        'parent_item_colon' => 'Parent Priority:',
        'edit_item'         => 'Edit Priority',
        'update_item'       => 'Update Priority',
        'add_new_item'      => 'Add New Priority',
        'new_item_name'     => 'New Priority Name',
        'menu_name'         => 'Priority',
    );

    $args = array(
        'hierarchical' => true,
        'public'       => true,
        'labels'       => $labels,
        'rewrite'      => array( 'slug' => 'priority' ),
    );

    register_taxonomy( 'usm_priority', 'usm_note', $args );
}
add_action( 'init', 'usm_register_priority_taxonomy' );

function usm_add_reminder_metabox() {
    add_meta_box(
        'usm_reminder_date',
        'Reminder Date',
        'usm_render_reminder_metabox',
        'usm_note',
        'side',
        'default'
    );
}
add_action( 'add_meta_boxes', 'usm_add_reminder_metabox' );

function usm_render_reminder_metabox( $post ) {
    $date = get_post_meta( $post->ID, '_usm_reminder_date', true );
    wp_nonce_field( 'usm_save_reminder_date', 'usm_reminder_nonce' );
    ?>
    <p>
        <label for="usm_reminder_date"><strong>Date <span style="color:red;">*</span></strong></label><br>
        <input
            type="date"
            id="usm_reminder_date"
            name="usm_reminder_date"
            value="<?php echo esc_attr( $date ); ?>"
            required
            style="width:100%;"
        >
    </p>
    <?php
    // Show any saved error message.
    $error = get_transient( 'usm_date_error_' . $post->ID );
    if ( $error ) {
        echo '<p style="color:red;">' . esc_html( $error ) . '</p>';
        delete_transient( 'usm_date_error_' . $post->ID );
    }
}

function usm_save_reminder_date( $post_id ) {
    // Autosave / revision guard.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( wp_is_post_revision( $post_id ) ) {
        return;
    }
    if ( get_post_type( $post_id ) !== 'usm_note' ) {
        return;
    }

    // Nonce check.
    if (
        ! isset( $_POST['usm_reminder_nonce'] ) ||
        ! wp_verify_nonce( sanitize_key( $_POST['usm_reminder_nonce'] ), 'usm_save_reminder_date' )
    ) {
        return;
    }

    // Capability check.
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Required field check.
    if ( empty( $_POST['usm_reminder_date'] ) ) {
        set_transient( 'usm_date_error_' . $post_id, 'Reminder date is required.', 60 );
        return;
    }

    $raw_date = sanitize_text_field( wp_unslash( $_POST['usm_reminder_date'] ) );

    // Validate format YYYY-MM-DD.
    $dt = DateTime::createFromFormat( 'Y-m-d', $raw_date );
    if ( ! $dt || $dt->format( 'Y-m-d' ) !== $raw_date ) {
        set_transient( 'usm_date_error_' . $post_id, 'Invalid date format.', 60 );
        return;
    }

    // Validate date is not in the past.
    $today = new DateTime( 'today' );
    if ( $dt < $today ) {
        set_transient( 'usm_date_error_' . $post_id, 'The reminder date cannot be in the past.', 60 );
        return;
    }

    update_post_meta( $post_id, '_usm_reminder_date', $raw_date );
}
add_action( 'save_post', 'usm_save_reminder_date' );

function usm_add_reminder_column( $columns ) {
    $columns['usm_reminder'] = 'Reminder Date';
    return $columns;
}
add_filter( 'manage_usm_note_posts_columns', 'usm_add_reminder_column' );

function usm_render_reminder_column( $column, $post_id ) {
    if ( $column === 'usm_reminder' ) {
        $date = get_post_meta( $post_id, '_usm_reminder_date', true );
        echo $date ? esc_html( $date ) : '—';
    }
}
add_action( 'manage_usm_note_posts_custom_column', 'usm_render_reminder_column', 10, 2 );

function usm_sortable_reminder_column( $columns ) {
    $columns['usm_reminder'] = 'usm_reminder';
    return $columns;
}
add_filter( 'manage_edit-usm_note_sortable_columns', 'usm_sortable_reminder_column' );

function usm_notes_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'priority'    => '',
            'before_date' => '',
        ),
        $atts,
        'usm_notes'
    );

    $query_args = array(
        'post_type'      => 'usm_note',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_query'     => array(),
        'tax_query'      => array(),
    );

    // Filter by priority (taxonomy slug).
    if ( ! empty( $atts['priority'] ) ) {
        $query_args['tax_query'][] = array(
            'taxonomy' => 'usm_priority',
            'field'    => 'slug',
            'terms'    => sanitize_text_field( $atts['priority'] ),
        );
    }

    // Filter by reminder date (≤ before_date).
    if ( ! empty( $atts['before_date'] ) ) {
        $before = sanitize_text_field( $atts['before_date'] );
        $query_args['meta_query'][] = array(
            'key'     => '_usm_reminder_date',
            'value'   => $before,
            'compare' => '<=',
            'type'    => 'DATE',
        );
    }

    // Only keep non-empty sub-arrays.
    if ( empty( $query_args['meta_query'] ) ) {
        unset( $query_args['meta_query'] );
    }
    if ( empty( $query_args['tax_query'] ) ) {
        unset( $query_args['tax_query'] );
    }

    $notes = new WP_Query( $query_args );

    ob_start();

    if ( ! $notes->have_posts() ) {
        echo '<p class="usm-notes-empty">' . esc_html( 'There are no notes with the specified parameters' ) . '</p>';
    } else {
        echo '<ul class="usm-notes-list">';
        while ( $notes->have_posts() ) {
            $notes->the_post();
            $date       = get_post_meta( get_the_ID(), '_usm_reminder_date', true );
            $priorities = get_the_terms( get_the_ID(), 'usm_priority' );
            $pri_names  = '';
            if ( $priorities && ! is_wp_error( $priorities ) ) {
                $pri_names = implode( ', ', wp_list_pluck( $priorities, 'name' ) );
            }
            ?>
            <li class="usm-note-item">
                <h3 class="usm-note-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <?php if ( $pri_names ) : ?>
                    <span class="usm-note-priority">Priority: <?php echo esc_html( $pri_names ); ?></span>
                <?php endif; ?>
                <?php if ( $date ) : ?>
                    <span class="usm-note-date">Reminder: <?php echo esc_html( $date ); ?></span>
                <?php endif; ?>
                <div class="usm-note-excerpt"><?php the_excerpt(); ?></div>
            </li>
            <?php
        }
        echo '</ul>';
        wp_reset_postdata();
    }

    return ob_get_clean();
}
add_shortcode( 'usm_notes', 'usm_notes_shortcode' );

function usm_notes_styles() {
    if ( ! is_admin() ) {
        wp_add_inline_style(
            'wp-block-library', // hooks onto an already-enqueued handle
            '
            .usm-notes-list {
                list-style: none;
                padding: 0;
                margin: 0;
            }
            .usm-note-item {
                border: 1px solid #ddd;
                border-radius: 4px;
                padding: 16px 20px;
                margin-bottom: 16px;
                background: #fafafa;
            }
            .usm-note-title {
                margin: 0 0 8px;
                font-size: 1.1em;
            }
            .usm-note-title a {
                text-decoration: none;
                color: #0073aa;
            }
            .usm-note-title a:hover {
                text-decoration: underline;
            }
            .usm-note-priority,
            .usm-note-date {
                display: inline-block;
                font-size: 0.85em;
                background: #e5f0fa;
                color: #0073aa;
                border-radius: 3px;
                padding: 2px 8px;
                margin-right: 8px;
                margin-bottom: 8px;
            }
            .usm-note-excerpt {
                margin-top: 8px;
                color: #555;
                font-size: 0.95em;
            }
            .usm-notes-empty {
                color: #888;
                font-style: italic;
            }
            '
        );
    }
}
add_action( 'wp_enqueue_scripts', 'usm_notes_styles' );
