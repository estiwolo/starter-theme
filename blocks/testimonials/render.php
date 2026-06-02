<?php
/**
 * Testimonials block.
 *
 * @package HCStarter
 */

$items   = get_field( 'items' );
?>

<section<?php echo hct_block_wrapper_attributes( $block, 'testimonials' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $items ) : ?>
		<div class="swiper testimonials__slider">
			<div class="swiper-wrapper testimonials__items">
			<?php foreach ( $items as $item ) : ?>
				<?php
				$quote  = isset( $item['quote'] ) ? $item['quote'] : '';
				$author = isset( $item['author'] ) ? $item['author'] : '';
				$role   = isset( $item['role'] ) ? $item['role'] : '';
				$image  = isset( $item['image'] ) ? $item['image'] : false;

				if ( ! $quote && ! $author ) {
					continue;
				}
				?>
				<figure class="swiper-slide testimonials__item">
					<?php if ( $image && ! empty( $image['ID'] ) ) : ?>
						<div class="testimonials__image">
							<?php echo wp_get_attachment_image( absint( $image['ID'] ), 'thumbnail', false, array( 'alt' => esc_attr( $author ) ) ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $quote ) : ?>
						<blockquote class="testimonials__quote"><?php echo wp_kses_post( wpautop( $quote ) ); ?></blockquote>
					<?php endif; ?>

					<?php if ( $author || $role ) : ?>
						<figcaption class="testimonials__cite">
							<?php if ( $author ) : ?>
								<strong><?php echo esc_html( $author ); ?></strong>
							<?php endif; ?>
							<?php if ( $role ) : ?>
								<span><?php echo esc_html( $role ); ?></span>
							<?php endif; ?>
						</figcaption>
					<?php endif; ?>
				</figure>
			<?php endforeach; ?>
			</div>
			<div class="swiper-pagination testimonials__pagination"></div>
		</div>

		<?php if ( count( $items ) > 1 ) : ?>
			<div class="testimonials__controls">
				<button class="testimonials__arrow testimonials__arrow--prev" type="button" aria-label="<?php esc_attr_e( 'Previous testimonial', 'hct-theme' ); ?>">
					<span aria-hidden="true"></span>
				</button>
				<button class="testimonials__arrow testimonials__arrow--next" type="button" aria-label="<?php esc_attr_e( 'Next testimonial', 'hct-theme' ); ?>">
					<span aria-hidden="true"></span>
				</button>
			</div>
		<?php endif; ?>
	<?php elseif ( ! empty( $block['is_preview'] ) ) : ?>
		<p class="testimonials__empty"><?php esc_html_e( 'Add testimonials.', 'hct-theme' ); ?></p>
	<?php endif; ?>
</section>
