<?php
if ( post_password_required() ) {
    return;
}
?>

<section id="comments">
    <?php if ( have_comments() ) : ?>
        <h2><?php
            printf(
                esc_html( _nx( '%1$s comment on &ldquo;%2$s&rdquo;', '%1$s comments on &ldquo;%2$s&rdquo;', get_comments_number(), 'comments title', 'my-theme' ) ),
                number_format_i18n( get_comments_number() ),
                '<em>' . get_the_title() . '</em>'
            );
        ?></h2>

        <ol class="comment-list">
            <?php
            wp_list_comments( array(
                'style'      => 'ol',
                'short_ping' => true,
                'callback'   => 'my_theme_comment',
            ) );
            ?>
        </ol>

        <?php the_comments_pagination(); ?>

    <?php endif; ?>

    <?php comment_form(); ?>
</section>

<?php
if ( ! function_exists( 'my_theme_comment' ) ) :
function my_theme_comment( $comment, $args, $depth ) {
    ?>
    <li id="comment-<?php comment_ID(); ?>" <?php comment_class( 'comment' ); ?>>
        <div class="comment-author"><?php comment_author_link(); ?></div>
        <div class="comment-meta">
            <a href="<?php echo esc_url( get_comment_link( $comment->comment_ID ) ); ?>">
                <?php echo esc_html( get_comment_date() ); ?>
            </a>
        </div>
        <div class="comment-body">
            <?php if ( '0' === $comment->comment_approved ) : ?>
                <em><?php esc_html_e( 'Your comment is awaiting moderation.', 'my-theme' ); ?></em>
            <?php endif; ?>
            <?php comment_text(); ?>
        </div>
        <?php comment_reply_link( array_merge( $args, array( 'depth' => $depth, 'max_depth' => $args['max_depth'] ) ) ); ?>
    </li>
    <?php
}
endif;
