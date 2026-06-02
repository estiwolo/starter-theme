<?php
/**
 * Logo Carousel block.
 *
 * @package HCStarter
 */

$logos   = get_field( 'logos' );
?>

<section<?php echo hct_block_wrapper_attributes( $block, 'logo-carousel' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $logos ) : ?>
		<div class="swiper logo-carousel__slider">
			<div class="swiper-wrapper logo-carousel__items">
				<?php foreach ( $logos as $item ) : ?>
					<?php
					$logo = $item;

					if ( ! $logo ) {
						continue;
					}

					$image_id = is_array( $logo ) && ! empty( $logo['ID'] ) ? absint( $logo['ID'] ) : 0;
					$alt      = is_array( $logo ) && ! empty( $logo['alt'] ) ? $logo['alt'] : '';
					?>
					<div class="swiper-slide logo-carousel__item">
						<?php echo wp_get_attachment_image( $image_id, 'medium', false, array( 'alt' => esc_attr( $alt ) ) ); ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php elseif ( ! empty( $block['is_preview'] ) ) : ?>
		<p class="logo-carousel__empty"><?php esc_html_e( 'Add logos.', 'hct-theme' ); ?></p>
	<?php endif; ?>
</section>
