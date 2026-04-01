<?php get_header(); ?>

<div id="wrapper">
    <main id="content">
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h1 class="entry-title"><?php the_title(); ?></h1>
                <div class="entry-meta">
                    <span class="date"><?php echo get_the_date(); ?></span>
                    <span class="author"><?php the_author(); ?></span>
                </div>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
                <div class="entry-footer">
                    <?php
                    the_tags( '<p>' . esc_html__( 'Tags: ', 'my-theme' ), ', ', '</p>' );
                    ?>
                </div>
            </article>

            <?php comments_template(); ?>

        <?php endwhile; ?>
    </main>

    <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
