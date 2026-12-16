<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TERROIR_VERSION', '1.0.0' );

function terroir_setup() {
	load_theme_textdomain( 'terroir', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_image_size( 'terroir-card', 640, 400, true );
	register_nav_menus( array(
		'primary' => __( 'Menu principal', 'terroir' ),
		'footer'  => __( 'Menu du pied de page', 'terroir' ),
	) );
}
add_action( 'after_setup_theme', 'terroir_setup' );

function terroir_scripts() {
	wp_enqueue_style( 'terroir-style', get_stylesheet_uri(), array(), TERROIR_VERSION );
	wp_enqueue_script( 'terroir-nav', get_template_directory_uri() . '/assets/nav.js', array(), TERROIR_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'terroir_scripts' );

function terroir_widgets() {
	register_sidebar( array(
		'name'          => __( 'Pied de page', 'terroir' ),
		'id'            => 'footer-1',
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'terroir_widgets' );

function terroir_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'terroir_excerpt_more' );

/** Réglages de personnalisation : titre et texte de la bannière d'accueil. */
function terroir_customize( $wp_customize ) {
	$wp_customize->add_section( 'terroir_hero', array(
		'title'    => __( "Bannière d'accueil", 'terroir' ),
		'priority' => 30,
	) );
	$fields = array(
		'terroir_hero_title' => array( __( 'Titre', 'terroir' ), 'text', __( 'Ensemble, faire grandir les territoires.', 'terroir' ) ),
		'terroir_hero_text'  => array( __( 'Texte', 'terroir' ), 'textarea', __( 'Des solutions pour le monde rural et l’agribusiness.', 'terroir' ) ),
		'terroir_hero_btn'   => array( __( 'Texte du bouton', 'terroir' ), 'text', __( 'Découvrir nos projets', 'terroir' ) ),
	);
	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $f[2],
			'sanitize_callback' => 'textarea' === $f[1] ? 'sanitize_textarea_field' : 'sanitize_text_field',
		) );
		$wp_customize->add_control( $id, array( 'label' => $f[0], 'section' => 'terroir_hero', 'type' => $f[1] ) );
	}
}
add_action( 'customize_register', 'terroir_customize' );

/** Carte d'article/projet réutilisable. */
function terroir_card() {
	?>
	<article <?php post_class( 'card' ); ?>>
		<?php if ( has_post_thumbnail() ) : ?>
			<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'terroir-card' ); ?></a>
		<?php endif; ?>
		<div class="in">
			<span class="meta"><?php echo esc_html( get_the_date() ); ?></span>
			<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
		</div>
	</article>
	<?php
}
