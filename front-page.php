<?php get_header(); ?>
<section class="hero">
	<div class="wrap">
		<h1><?php echo esc_html( get_theme_mod( 'terroir_hero_title', __( 'Ensemble, faire grandir les territoires.', 'terroir' ) ) ); ?></h1>
		<p><?php echo esc_html( get_theme_mod( 'terroir_hero_text', __( 'Des solutions pour le monde rural et l’agribusiness.', 'terroir' ) ) ); ?></p>
		<a class="btn" href="<?php echo esc_url( post_type_exists( 'projet' ) ? get_post_type_archive_link( 'projet' ) : home_url( '/' ) ); ?>"><?php echo esc_html( get_theme_mod( 'terroir_hero_btn', __( 'Découvrir nos projets', 'terroir' ) ) ); ?></a>
	</div>
</section>

<?php if ( post_type_exists( 'projet' ) ) :
	$projets = new WP_Query( array( 'post_type' => 'projet', 'posts_per_page' => 3, 'no_found_rows' => true ) );
	if ( $projets->have_posts() ) : ?>
	<section class="section">
		<div class="wrap">
			<h2><?php esc_html_e( 'Nos projets', 'terroir' ); ?></h2>
			<div class="cards">
				<?php while ( $projets->have_posts() ) : $projets->the_post(); terroir_card(); endwhile; wp_reset_postdata(); ?>
			</div>
		</div>
	</section>
<?php endif; endif; ?>

<section class="section alt">
	<div class="wrap">
		<h2><?php esc_html_e( 'Actualités', 'terroir' ); ?></h2>
		<div class="cards">
			<?php
			$news = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
			if ( $news->have_posts() ) :
				while ( $news->have_posts() ) : $news->the_post(); terroir_card(); endwhile;
				wp_reset_postdata();
			else :
				echo '<p>' . esc_html__( 'Aucune actualité pour le moment.', 'terroir' ) . '</p>';
			endif;
			?>
		</div>
	</div>
</section>
<?php get_footer(); ?>
