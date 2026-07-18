<?php
/** Reusable program card. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$program_id = isset( $args['program_id'] ) ? absint( $args['program_id'] ) : get_the_ID();
if ( ! $program_id ) { return; }
$summary = get_field( 'program_short_summary', $program_id );
$duration = get_field( 'program_duration', $program_id );
$mode = get_field( 'program_mode', $program_id );
$status = get_field( 'program_status', $program_id );
$terms = get_the_terms( $program_id, 'program_category' );
$category = ( ! is_wp_error( $terms ) && $terms ) ? $terms[0]->name : '';
?>
<article class="program-card">
    <a class="program-card-image" href="<?php echo esc_url( get_permalink( $program_id ) ); ?>">
        <?php if ( has_post_thumbnail( $program_id ) ) : ?>
            <?php echo get_the_post_thumbnail( $program_id, 'large', array( 'class' => 'program-card-thumbnail', 'loading' => 'lazy' ) ); ?>
        <?php else : ?><div class="program-card-placeholder"><span>Program</span></div><?php endif; ?>
    </a>
    <div class="program-card-content">
        <div class="program-card-topline">
            <?php if ( $category ) : ?><span class="program-card-category"><?php echo esc_html( $category ); ?></span><?php endif; ?>
            <?php if ( $status ) : ?><span class="program-status program-status--<?php echo esc_attr( sanitize_html_class( $status ) ); ?>"><?php echo esc_html( tentmaker_program_status_label( $status ) ); ?></span><?php endif; ?>
        </div>
        <h3 class="program-card-title"><a href="<?php echo esc_url( get_permalink( $program_id ) ); ?>"><?php echo esc_html( get_the_title( $program_id ) ); ?></a></h3>
        <?php if ( $summary ) : ?><p class="program-card-summary"><?php echo esc_html( $summary ); ?></p><?php endif; ?>
        <?php if ( $duration || $mode ) : ?><div class="program-card-meta">
            <?php if ( $duration ) : ?><span><strong>Duration:</strong> <?php echo esc_html( $duration ); ?></span><?php endif; ?>
            <?php if ( $mode ) : ?><span><strong>Mode:</strong> <?php echo esc_html( $mode ); ?></span><?php endif; ?>
        </div><?php endif; ?>
        <a class="program-card-link" href="<?php echo esc_url( get_permalink( $program_id ) ); ?>">View Program <span aria-hidden="true">→</span></a>
    </div>
</article>
