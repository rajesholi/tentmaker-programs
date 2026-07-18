<?php
/** Home programs section. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$page_id = get_queried_object_id();
$eyebrow = get_field( 'home_programs_eyebrow', $page_id ) ?: 'Explore Our Programs';
$heading = get_field( 'home_programs_heading', $page_id ) ?: 'Practical programs built for real outcomes';
$intro = get_field( 'home_programs_introduction', $page_id );
$programs = get_field( 'home_featured_programs', $page_id );
$button = get_field( 'programs_archive_button_text', $page_id ) ?: 'View All Programs';
if ( ! $programs ) {
    $programs = get_posts( array( 'post_type'=>'tm_program','post_status'=>'publish','posts_per_page'=>4,'orderby'=>array('menu_order'=>'ASC','date'=>'DESC') ) );
}
if ( ! $programs ) { return; }
?>
<section class="home-programs-section" aria-labelledby="home-programs-heading">
    <div class="container">
        <div class="home-programs-heading">
            <div>
                <span class="program-page-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
                <h2 id="home-programs-heading"><?php echo esc_html( $heading ); ?></h2>
                <?php if ( $intro ) : ?><p><?php echo esc_html( $intro ); ?></p><?php endif; ?>
            </div>
            <a class="button button-outline" href="<?php echo esc_url( get_post_type_archive_link( 'tm_program' ) ); ?>"><?php echo esc_html( $button ); ?> →</a>
        </div>
        <div class="programs-grid">
            <?php foreach ( $programs as $program ) : ?>
                <?php get_template_part( 'template-parts/program-page/program-card', null, array( 'program_id' => is_object( $program ) ? $program->ID : $program ) ); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
