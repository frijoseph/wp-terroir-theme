<?php get_header(); ?>
<section class="section">
	<div class="wrap entry">
		<h1><?php esc_html_e( 'Page introuvable', 'terroir' ); ?></h1>
		<p><?php esc_html_e( "La page demandée n'existe pas ou a été déplacée.", 'terroir' ); ?></p>
		<?php get_search_form(); ?>
		<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( "Retour à l'accueil", 'terroir' ); ?></a>
	</div>
</section>
<?php get_footer(); ?>
