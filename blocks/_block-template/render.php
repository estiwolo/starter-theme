<?php
/**
 * Block Template render file.
 *
 * @package HCStarter
 */

$heading = get_field( 'heading' );
$text    = get_field( 'text' );
?>

<section<?php echo hct_block_wrapper_attributes( $block, 'block-template' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $heading ) : ?>
		<h2 class="block-template__heading"><?php echo esc_html( $heading ); ?></h2>
	<?php endif; ?>

	<?php if ( $text ) : ?>
		<div class="block-template__text">
			<?php echo wp_kses_post( $text ); ?>
		</div>
	<?php endif; ?>
</section>
