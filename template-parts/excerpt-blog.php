<?php 


?>


<li class="single-post-excerpt">
	<div class="latest-post">
		<?php the_post_thumbnail( 'thumbnail' ); ?>
	</div>
	<div class="recent-posts-content">
		<h4><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h4>
		<h6><?php echo esc_html( get_the_date() ); ?></h6>
		<div>
			<?php the_excerpt(); ?>
			<br />
		</div>
	</div>
	<a href="<?php echo esc_url( get_permalink() ); ?>" class="button read-more-recent"><?php esc_html_e( 'Read more', 'hct-theme' ); ?></a>
</li>
