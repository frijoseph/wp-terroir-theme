<?php get_header(); ?>
<section class="section">
	<div class="wrap">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'entry' ); ?>>
				<h1><?php the_title(); ?></h1>
				<p class="meta">
					<?php echo esc_html( get_the_date() ); ?>
					<?php
					if ( 'projet' === get_post_type() ) {
						$region = get_post_meta( get_the_ID(), 'te_region', true );
						$statut = get_post_meta( get_the_ID(), 'te_statut', true );
						$parts  = array_filter( array( $region, $statut ) );
						if ( $parts ) {
							echo ' · ' . esc_html( implode( ' · ', $parts ) );
						}
					}
					?>
				</p>
				<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } ?>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
			<?php comments_template(); ?>
		<?php endwhile; ?>
	</div>
</section>
<?php get_footer(); ?>
