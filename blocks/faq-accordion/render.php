<?php
/**
 * FAQ Accordion block.
 *
 * @package HCStarter
 */

$items           = get_field( 'items' );
$first_item_open = (bool) get_field( 'first_item_open' );
?>

<section<?php echo hct_block_wrapper_attributes( $block, 'faq-accordion' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $items ) : ?>
		<div class="faq-accordion__items">
			<?php foreach ( $items as $index => $item ) : ?>
				<?php
				$question = isset( $item['question'] ) ? $item['question'] : '';
				$answer   = isset( $item['answer'] ) ? $item['answer'] : '';

				if ( ! $question && ! $answer ) {
					continue;
				}

				$panel_id = wp_unique_id( 'faq-panel-' );
				?>
				<div class="faq-accordion__item">
					<button class="faq-accordion__question" type="button" aria-expanded="<?php echo esc_attr( 0 === $index && $first_item_open ? 'true' : 'false' ); ?>" aria-controls="<?php echo esc_attr( $panel_id ); ?>">
						<span><?php echo esc_html( $question ); ?></span>
						<span class="faq-accordion__icon" aria-hidden="true"></span>
					</button>
					<div id="<?php echo esc_attr( $panel_id ); ?>" class="faq-accordion__answer"<?php echo 0 === $index && $first_item_open ? '' : ' hidden'; ?>>
						<?php echo wp_kses_post( $answer ); ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php elseif ( ! empty( $block['is_preview'] ) ) : ?>
		<p class="faq-accordion__empty"><?php esc_html_e( 'Add FAQ items.', 'hct-theme' ); ?></p>
	<?php endif; ?>
</section>
