<?php
/** Shared layout for SPARK information pages; content remains in WordPress. */
if ( isset( $_GET['l'] ) ) {
	$requested_language = sanitize_key( wp_unslash( $_GET['l'] ) );
	if ( in_array( $requested_language, array( 'en', 'fr' ), true ) ) {
		$_SESSION['slang'] = $requested_language;
	}
}

$spark_language = isset( $_SESSION['slang'] ) && 'fr' === $_SESSION['slang'] ? 'fr' : 'en';
$is_french = 'fr' === $spark_language;
$page_id = get_queried_object_id();
$parent_uri = get_template_directory_uri();
$switch_language = $is_french ? 'en' : 'fr';
$switch_url = add_query_arg( 'l', $switch_language, get_permalink( $page_id ) );
$spark_home_url = add_query_arg( 'l', $spark_language, home_url( '/' ) );
$page_heading = get_the_title( $page_id );
$content_language = $spark_language;
$page_content = $is_french ? (string) get_field( 'content_fr', $page_id ) : '';

if ( $is_french ) {
	$french_titles = array(
		'about-spark' => 'À propos de SPARK',
		'academic-innovation-fund-page' => 'Fonds d’innovation académique',
	);
	$french_title = trim( (string) get_field( 'title_fr', $page_id ) );
	$page_heading = $french_title && ! preg_match( '/\s*-\s*FR$/i', $french_title )
		? $french_title : $french_titles[ get_post_field( 'post_name', $page_id ) ];
}

if ( '' === trim( $page_content ) ) {
	$page_content = get_post_field( 'post_content', $page_id );
	$content_language = 'en';
}

// Legacy About content starts with its own bold title. Use the page h1 instead.
if ( 'about-spark' === get_post_field( 'post_name', $page_id ) ) {
	$page_content = preg_replace( '~^\s*(?:<p>\s*)?<(strong|b)>\s*(?:About Page|About SPARK|À propos de SPARK)\s*</\1>\s*(?:</p>)?~iu', '', $page_content, 1 );
}
$page_content = apply_filters( 'the_content', $page_content );
$page_content = preg_replace( array( '/<h1\b([^>]*)>/i', '/<\/h1>/i' ), array( '<h2$1>', '</h2>' ), $page_content );

get_header();
?>
<main id="main-content" class="container py-4 spark-information-page" lang="<?php echo esc_attr( $spark_language ); ?>">
	<header class="spark-module-branding d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
		<a class="spark-module-logo" href="<?php echo esc_url( $spark_home_url ); ?>">
			<img src="<?php echo esc_url( $parent_uri . '/img/spark_logo' . ( $is_french ? '_fr' : '' ) . '.png' ); ?>" alt="<?php echo esc_attr( $is_french ? 'SPARK — Trousse académique pour étudiants' : 'SPARK — Student Papers and Academic Research Kit' ); ?>" width="735" height="111" class="img-fluid">
		</a>
		<a class="btn btn-outline-secondary align-self-start align-self-sm-center" href="<?php echo esc_url( $switch_url ); ?>" lang="<?php echo esc_attr( $switch_language ); ?>"><?php echo esc_html( $is_french ? 'English' : 'Français' ); ?></a>
	</header>

	<nav class="spark-module-breadcrumbs" aria-label="<?php echo esc_attr( $is_french ? 'Fil d’Ariane' : 'Breadcrumb' ); ?>">
		<ol class="breadcrumb mb-0">
			<li class="breadcrumb-item"><a href="<?php echo esc_url( $spark_home_url ); ?>"><?php echo esc_html( $is_french ? 'Accueil SPARK' : 'SPARK Home' ); ?></a></li>
			<li class="breadcrumb-item active" aria-current="page"><?php echo esc_html( $page_heading ); ?></li>
		</ol>
	</nav>

	<article class="spark-module-content spark-information-content">
		<h1><?php echo esc_html( $page_heading ); ?></h1>
		<div class="spark-information-body" lang="<?php echo esc_attr( $content_language ); ?>">
			<?php echo $page_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</article>
	<p class="mt-4 mb-0"><a class="btn btn-outline-primary" href="<?php echo esc_url( $spark_home_url ); ?>"><?php echo esc_html( $is_french ? 'Explorer les modules SPARK' : 'Explore SPARK modules' ); ?></a></p>
</main>
<?php get_footer(); ?>
