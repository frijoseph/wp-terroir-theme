<?php get_header(); ?>
<section class="section">
	<div class="wrap">
		<?php if ( is_home() && ! is_front_page() ) : ?><h1 class="screen-reader-text"><?php single_post_title(); ?></h1><?php endif; ?>
		<?php if ( have_posts() ) : ?>
			<div class="cards">
				<?php while ( have_posts() ) : the_post(); terroir_card(); endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'class' => 'pagination', 'prev_text' => '‹', 'next_text' => '›' ) ); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Aucun contenu trouvé.', 'terroir' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
