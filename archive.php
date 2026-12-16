<?php get_header(); ?>
<section class="section">
	<div class="wrap">
		<h1><?php the_archive_title(); ?></h1>
		<?php the_archive_description( '<p class="meta">', '</p>' ); ?>
		<?php if ( have_posts() ) : ?>
			<div class="cards">
				<?php while ( have_posts() ) : the_post(); terroir_card(); endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'class' => 'pagination', 'prev_text' => '‹', 'next_text' => '›' ) ); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Aucun contenu trouvé.', 'terroir' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
