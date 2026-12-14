<?php
	
	/**
	 * Template Name: Распродажа
	 * Template Post Type: page
	**/
	
	include 'header.php';

	/*
	 * Товары распродажи: товары с атрибутом «Распродажа» (pa_распродажа)
	 * и товары, у которых указана цена распродажи.
	 */
	$sale_ids = function_exists( 'wc_get_product_ids_on_sale' ) ? wc_get_product_ids_on_sale() : array();

	if ( taxonomy_exists( 'pa_распродажа' ) ) {
		$sale_ids = array_merge( $sale_ids, get_posts( array(
			'post_type'   => 'product',
			'numberposts' => -1,
			'fields'      => 'ids',
			'tax_query'   => array(
				array(
					'taxonomy' => 'pa_распродажа',
					'operator' => 'EXISTS',
				),
			),
		) ) );
	}

	$args = array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'post__in'       => $sale_ids ? array_unique( $sale_ids ) : array( 0 ),
	);
	$query = new WP_Query( $args );
	
?>

<!-- Home section -->
<section class="site-wrap">
	<div class="jobs-home-section home-bg-models" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/hero.webp)"></div>

	<?php get_template_part( 'template-parts/header-section/header-section' ); ?>

	<div class="container">
		<div class="row align-items-center home-section-height min-home-section-height">
			<div class="col text-center">
				<h1 class="home-title">Распродажа</h1>
			</div>
		</div>
	</div>
</section>
<!-- /Home section -->


<!-- Archive sale -->
<section class="archive-product-section">
	<div class="container">
		<div class="row g-4">
			<?php
				while ( $query->have_posts() ) {

					$query->the_post();

					wc_get_template_part( 'content', 'sale' );

				}
				wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<!-- /Archive sale -->


<?php include 'footer-1.php'; ?>