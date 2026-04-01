<?php get_header(); ?>

<div id="wrapper">
    <main id="content">
        <h1 class="entry-title">
            <?php
            if ( is_category() ) {
                echo esc_html__( 'Category: ', 'my-theme' ) . single_cat_title( '', false );
            } elseif ( is_tag() ) {
                echo esc_html__( 'Tag: ', 'my-theme' ) . single_tag_title( '', false );
            } elseif ( is_author() ) {
                echo esc_html__( 'Author: ', 'my-theme' ) . get_the_author();
            } elseif ( is_year() ) {
                echo esc_html__( 'Year: ', 'my-theme' ) . get_the_date( 'Y' );
            } elseif ( is_month() ) {
                echo esc_html__( 'Month: ', 'my-theme' ) . get_the_date( 'F Y' );
            } elseif ( is_day() ) {
                echo esc_html__( 'Day: ', 'my-theme' ) . get_the_date();
            } else {
                esc_html_e( 'Archives', 'my-theme' );
            }
            ?>
        </h1>

        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <h2 class="entry-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <div class="entry-meta">
                        <span class="date"><?php echo get_the_date(); ?></span>
                        <span class="author"><?php the_author(); ?></span>
                    </div>
                    <div class="entry-summary">
                        <?php the_excerpt(); ?>
                    </div>
                </article>
            <?php endwhile; ?>

            <?php the_posts_pagination(); ?>

        <?php else : ?>
            <p><?php esc_html_e( 'No posts found.', 'my-theme' ); ?></p>
        <?php endif; ?>
    </main>

    <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
