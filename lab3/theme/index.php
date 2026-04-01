<?php get_header(); ?>

<div id="wrapper">
    <main id="content">
        <?php if ( have_posts() ) : ?>
            <?php
            // Show only the last 5 posts on the main page
            $args = array(
                'posts_per_page' => 5,
            );
            $query = new WP_Query( $args );
            ?>

            <?php while ( $query->have_posts() ) : $query->the_post(); ?>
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
                    <a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'my-theme' ); ?></a>
                </article>
            <?php endwhile; ?>

            <?php wp_reset_postdata(); ?>
        <?php else : ?>
            <p><?php esc_html_e( 'No posts found.', 'my-theme' ); ?></p>
        <?php endif; ?>
    </main>

    <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
