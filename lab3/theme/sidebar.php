<aside id="sidebar">
    <?php if ( is_active_sidebar( 'main-sidebar' ) ) : ?>
        <?php dynamic_sidebar( 'main-sidebar' ); ?>
    <?php else : ?>
        <div class="widget">
            <h2 class="widget-title"><?php esc_html_e( 'Recent Posts', 'my-theme' ); ?></h2>
            <ul>
                <?php
                $recent = new WP_Query( array( 'posts_per_page' => 5 ) );
                while ( $recent->have_posts() ) :
                    $recent->the_post();
                ?>
                    <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                <?php endwhile; wp_reset_postdata(); ?>
            </ul>
        </div>
    <?php endif; ?>
</aside>
