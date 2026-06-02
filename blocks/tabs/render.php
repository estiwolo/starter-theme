<?php
/**
 * Tabs block.
 *
 * @package HCStarter
 */

$tabs    = get_field( 'tabs' );
$uid     = wp_unique_id( 'tabs-' );
?>

<section<?php echo hct_block_wrapper_attributes( $block, 'tabs-block' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $tabs ) : ?>
		<div class="tabs-block__nav" role="tablist" aria-label="<?php esc_attr_e( 'Tabbed content', 'hct-theme' ); ?>">
			<?php foreach ( $tabs as $index => $tab ) : ?>
				<?php
				$title    = isset( $tab['title'] ) ? $tab['title'] : '';
				$tab_id   = $uid . '-tab-' . $index;
				$panel_id = $uid . '-panel-' . $index;
				?>
				<button id="<?php echo esc_attr( $tab_id ); ?>" class="tabs-block__tab" type="button" role="tab" aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $panel_id ); ?>" tabindex="<?php echo 0 === $index ? '0' : '-1'; ?>">
					<?php echo esc_html( $title ); ?>
				</button>
			<?php endforeach; ?>
		</div>

		<div class="tabs-block__panels">
			<?php foreach ( $tabs as $index => $tab ) : ?>
				<?php
				$content  = isset( $tab['content'] ) ? $tab['content'] : '';
				$tab_id   = $uid . '-tab-' . $index;
				$panel_id = $uid . '-panel-' . $index;
				?>
				<div id="<?php echo esc_attr( $panel_id ); ?>" class="tabs-block__panel" role="tabpanel" aria-labelledby="<?php echo esc_attr( $tab_id ); ?>"<?php echo 0 === $index ? '' : ' hidden'; ?>>
					<?php echo wp_kses_post( $content ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php elseif ( ! empty( $block['is_preview'] ) ) : ?>
		<p class="tabs-block__empty"><?php esc_html_e( 'Add tabs.', 'hct-theme' ); ?></p>
	<?php endif; ?>
</section>
