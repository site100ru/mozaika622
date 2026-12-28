<?php

	/**
	 * Template Name: Страница архива шкафов
	 * Template Post Type: page, product_cat
	 **/

	defined( 'ABSPATH' ) || exit;

	get_header();

	/*
	 * Табы каталога — подкатегории категории «Шкафы».
	 * Если подкатегорий нет — выводятся товары текущей категории без табов (с пагинацией).
	 */
	$product_cat = get_queried_object();

	// Корневая категория («Шкафы»)
	$parent_cat = $product_cat;
	while ( $parent_cat && $parent_cat->parent != 0 ) {
		$parent_cat = get_term( $parent_cat->parent, 'product_cat' );
	}

	// Шаблон общий для всех категорий, кроме «Кухонь»: текст «Каталог шкафов» — только у «Шкафов», у остальных — название категории
	$is_closets = ( 'Шкафы' === $parent_cat->name );

	$tabs = get_terms( array(
		'taxonomy'   => 'product_cat',
		'parent'     => $parent_cat->term_id,
		'hide_empty' => true,
	) );
	if ( is_wp_error( $tabs ) ) {
		$tabs = array();
	}
	$tabs = array_values( $tabs ); 

	// Активный таб — текущая подкатегория, на странице корневой категории — первый
	$active_tab = 0;
	foreach ( $tabs as $index => $tab ) {
		if ( $tab->term_id == $product_cat->term_id ) {
			$active_tab = $index;
		}
	}

?>


<!-- Home section -->
<section class="site-wrap">
	<div class="jobs-home-section home-bg-closet" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/pages/hero-closet.webp)"></div>

	<?php get_template_part( 'template-parts/header-section/header-section' ); ?>

	<div class="container">
		<div class="row align-items-center home-section-height min-home-section-height">
			<div class="col text-center">
				<h1 class="home-title"><?php echo $is_closets ? 'Каталог шкафов' : esc_html( $parent_cat->name ); ?></h1>
			</div>
		</div>
	</div>
</section>
<!-- /Home section -->


<!-- ARCHIVE PRODUCT SECTION -->
<section id="catalog" class="archive-product-section pt-5">
	<div class="container">
		<div class="row">
			<div class="col text-center">
				<h2><?php echo $is_closets ? 'Каталог шкафов для заказа по вашим размерам' : esc_html( $parent_cat->name ) . ' на заказ по вашим размерам'; ?></h2>
			</div>
		</div>

		<?php if ( $tabs ) : ?>

		<div class="nav-scroller mb-0 position-relative z-2">
			<ul class="nav tablist justify-content-center d-flex mx-auto my-0 gap-2 gap-lg-4 text-center align-items-center myTab" id="closetTab" role="tablist">
				<?php foreach ( $tabs as $index => $tab ) : ?>
				<li class="nav-item" role="presentation">
					<button class="nav-link<?php echo $index == $active_tab ? ' active' : ''; ?>" id="closetTab-<?php echo $index; ?>-tab" data-bs-toggle="tab" data-bs-target="#closetTab-<?php echo $index; ?>" type="button" role="tab" aria-controls="closetTab-<?php echo $index; ?>" aria-selected="<?php echo $index == $active_tab ? 'true' : 'false'; ?>">
						<?php echo esc_html( $tab->name ); ?>
					</button>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="tab-content">
			<?php foreach ( $tabs as $index => $tab ) : ?>
			<div class="tab-pane fade<?php echo $index == $active_tab ? ' show active' : ''; ?>" id="closetTab-<?php echo $index; ?>" role="tabpanel" aria-labelledby="closetTab-<?php echo $index; ?>-tab" tabindex="0">
				<div class="row g-4">
					<?php
						$tab_paged = $index == $active_tab ? max( 1, (int) get_query_var( 'paged' ) ) : 1;
						$args = array(
							'post_type'      => 'product',
							'post_status'    => 'publish',
							'posts_per_page' => mozaika_catalog_per_page(),
							'paged'          => $tab_paged,
							'tax_query'      => array(
								array(
									'taxonomy' => 'product_cat',
									'field'    => 'term_id',
									'terms'    => $tab->term_id,
								),
							),
						);
						$query = new WP_Query( $args );

						while ( $query->have_posts() ) {

							$query->the_post();

							wc_get_template_part( 'content', 'closets' );

						}
						wp_reset_postdata();
					?>
				</div>
				<?php
					wc_get_template( 'loop/pagination.php', array(
						'total'   => $query->max_num_pages,
						'current' => $tab_paged,
						'base'    => trailingslashit( get_term_link( $tab ) ) . 'page/%#%/#catalog',
						'format'  => '',
					) );
				?>
			</div>
			<?php endforeach; ?>
		</div>

		<?php else : ?>

		<div class="row g-4">
			<?php
				if ( woocommerce_product_loop() ) {

					if ( wc_get_loop_prop( 'total' ) ) {

						while ( have_posts() ) {

							the_post();

							/**
							 * Hook: woocommerce_shop_loop.
							 */
							do_action( 'woocommerce_shop_loop' );

							wc_get_template_part( 'content', 'closets' );

						}
					}

				} else {
					/**
					 * Hook: woocommerce_no_products_found.
					 *
					 * @hooked wc_no_products_found - 10
					 */
					do_action( 'woocommerce_no_products_found' );
				}
			?>
		</div>

		<?php
			/**
			 * Пагинация (woocommerce/loop/pagination.php)
			 */
			woocommerce_pagination();
		?>

		<?php endif; ?>
	</div>
</section>
<!-- /ARCHIVE PRODUCT SECTION -->


<?php get_footer( '1' ); ?>
