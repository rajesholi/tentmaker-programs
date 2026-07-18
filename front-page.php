<?php
/** Front page template. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="primary" class="site-main">
    <section class="home-intro">
        <div class="container">
            <h1><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
            <p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
        </div>
    </section>
    <?php get_template_part( 'template-parts/home-page/programs-section' ); ?>
</main>
<?php get_footer(); ?>
