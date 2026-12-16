<?php get_header(); ?>
<section class="section">
	<div class="wrap">
		<h1><?php printf( esc_html__( 'Résultats pour : %s', 'terroir' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<div class="cards"><?php while ( have_posts() ) : the_post(); terroir_card(); endwhile; ?></div>
			<?php the_posts_pagination( array( 'class' => 'pagination' ) ); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Aucun résultat.', 'terroir' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
