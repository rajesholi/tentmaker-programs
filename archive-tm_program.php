<?php
/** Programs archive. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="primary" class="site-main programs-archive">
    <section class="programs-archive-hero"><div class="container"><span class="program-page-eyebrow">Learning Opportunities</span><h1>Explore Our Programs</h1><p>Discover practical, mentor-supported programs designed to build skills, character, confidence, and meaningful career opportunities.</p></div></section>
    <section class="programs-archive-content"><div class="container">
        <?php if ( have_posts() ) : ?>
            <div class="programs-grid">
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php get_template_part( 'template-parts/program-page/program-card', null, array( 'program_id' => get_the_ID() ) ); ?>
                <?php endwhile; ?>
            </div>
            <nav class="program-pagination" aria-label="Programs pagination"><?php the_posts_pagination( array( 'mid_size'=>1, 'prev_text'=>'← Previous', 'next_text'=>'Next →' ) ); ?></nav>
        <?php else : ?><div class="programs-empty-state"><h2>No programs found</h2></div><?php endif; ?>
    </div></section>
</main>
<?php get_footer(); ?>
