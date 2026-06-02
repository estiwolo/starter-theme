<?php
/**
 * Number Counter block.
 *
 * @package HCStarter
 */

$items   = get_field( 'items' );
?>

<section<?php echo hct_block_wrapper_attributes( $block, 'number-counter number-counter--animate' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $items ) : ?>
		<div class="number-counter__items">
			<?php foreach ( $items as $item ) : ?>
				<?php
				$prefix = isset( $item['prefix'] ) ? $item['prefix'] : '';
				$number = isset( $item['number'] ) ? $item['number'] : '';
				$suffix = isset( $item['suffix'] ) ? $item['suffix'] : '';
				$label  = isset( $item['label'] ) ? $item['label'] : '';

				if ( '' === $number && ! $label ) {
					continue;
				}
				?>
				<div class="number-counter__item">
					<div class="number-counter__value">
						<?php if ( $prefix ) : ?>
							<span class="number-counter__prefix"><?php echo esc_html( $prefix ); ?></span>
						<?php endif; ?>
						<span class="number-counter__number" data-number="<?php echo esc_attr( $number ); ?>">0</span>
						<?php if ( $suffix ) : ?>
							<span class="number-counter__suffix"><?php echo esc_html( $suffix ); ?></span>
						<?php endif; ?>
					</div>

					<?php if ( $label ) : ?>
						<p class="number-counter__label"><?php echo esc_html( $label ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php elseif ( ! empty( $block['is_preview'] ) ) : ?>
		<p class="number-counter__empty"><?php esc_html_e( 'Add numbers.', 'hct-theme' ); ?></p>
	<?php endif; ?>
</section>
