<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="demo-header demo-shell">
	<a class="demo-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/logo.png' ); ?>" alt="Lumiri Weather" width="1268" height="758">
	</a>
	<nav class="demo-nav" aria-label="Weather examples">
		<?php
		$pages = [
			'forecast' => 'Forecast',
			'map'      => 'Map',
			'sidebar'  => 'Layouts',
			'alerts'   => 'Alerts',
			'compare'  => 'Sources',
			'mobile'   => 'Mobile',
			'dark'     => 'Dark theme',
		];
		foreach ( $pages as $slug => $label ) {
			$page = get_page_by_path( $slug );
			if ( $page ) {
				printf( '<a href="%s"%s>%s</a>', esc_url( get_permalink( $page ) ), is_page( $page->ID ) ? ' aria-current="page"' : '', esc_html( $label ) );
			}
		}
		?>
	</nav>
</header>
<main class="demo-main demo-shell">
	<?php while ( have_posts() ) : the_post(); ?>
		<h1><?php the_title(); ?></h1>
		<?php the_content(); ?>
	<?php endwhile; ?>
</main>
<?php wp_footer(); ?>
</body>
</html>
