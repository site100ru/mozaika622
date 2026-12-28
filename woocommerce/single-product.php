<?php
	/**
	 * The Template for displaying all single products
	 *
	 * This template can be overridden by copying it to yourtheme/woocommerce/single-product.php.
	 *
	 * HOWEVER, on occasion WooCommerce will need to update template files and you
	 * (the theme developer) will need to copy the new files to your theme to
	 * maintain compatibility. We try to do this as little as possible, but it does
	 * happen. When this occurs the version of the template file will be bumped and
	 * the readme will list any important changes.
	 *
	 * @see 	    https://docs.woocommerce.com/document/template-structure/
	 * @package 	WooCommerce/Templates
	 * @version     1.6.4
	 */

	
	if ( ! defined( 'ABSPATH' ) ) {
		exit; // Exit if accessed directly
	}

	
	get_header();


	/*
	 * Вид страницы товара ($single_product_type), используется также в content-single-product.php:
	 *   'sale'    — товар со страницы распродажи (атрибут «Распродажа» или цена распродажи)
	 *   'closet'  — любой товар не из «Кухонь» (шкафы, гардеробные, спальни…)
	 *   'product' — кухня
	 */
	global $single_product_type;
	$single_product_type = 'product';

	$single_product = wc_get_product( get_queried_object_id() );

	foreach ( wc_get_product_terms( get_queried_object_id(), 'product_cat' ) as $product_cat ) {
		$parent_cat = $product_cat;
		while ( $parent_cat && $parent_cat->parent != 0 ) {
			$parent_cat = get_term( $parent_cat->parent, 'product_cat' );
		}
		if ( $parent_cat && $parent_cat->name != 'Кухни' ) {
			$single_product_type = 'closet';
		}
	}

	if ( ( $single_product && $single_product->is_on_sale() ) || ( taxonomy_exists( 'pa_распродажа' ) && has_term( '', 'pa_распродажа', get_queried_object_id() ) ) ) {
		$single_product_type = 'sale';
	}

	// Фон первого экрана: «Изображение товара», без него — общий фон по типу товара
	if ( has_post_thumbnail( get_queried_object_id() ) ) {
		$home_bg_class = '';
		$home_bg_image = get_the_post_thumbnail_url( get_queried_object_id(), 'full' );
	} elseif ( $single_product_type == 'closet' ) {
		$home_bg_class = ' home-bg-closet';
		$home_bg_image = get_stylesheet_directory_uri() . '/img/pages/hero-closet.webp';
	} else {
		$home_bg_class = ' home-bg-models';
		$home_bg_image = get_stylesheet_directory_uri() . '/img/cucina/hero.webp';
	}
	
?>


<!-- Home section -->
<section class="site-wrap">
	<div class="jobs-home-section<?php echo $home_bg_class; ?>" style="background-image: url(<?php echo esc_url( $home_bg_image ); ?>)"></div>

	<?php get_template_part( 'template-parts/header-section/header-section' ); ?>

	<div class="container">
		<div class="row align-items-center home-section-height min-home-section-height">
			<div class="col text-center">
				<h1 class="home-title"><?php echo get_the_title( get_queried_object_id() ); ?></h1>
				<?php if ( $single_product_type == 'sale' ) : ?>
				<p class="home-subtitle mb-0">Кухня со страницы распродажи</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
<!-- /Home section -->


<?php while ( have_posts() ) : ?>
	<?php the_post(); ?>

	<?php wc_get_template_part( 'content', 'single-product' ); ?>

<?php endwhile; // end of the loop. ?>


<?php if ( $single_product_type != 'sale' ) : ?>
<!-- Section Portfolio -->
<?php
	// Последние работы — только из рубрик портфолио, связанных с верхней категорией товара
	// (поле «Рубрики портфолио» у категории товара, см. mozaika_product_portfolio_cats в functions.php).
	// Нет связанных рубрик (или в них нет работ) — выводятся просто последние работы.
	$portfolio_cats = mozaika_product_portfolio_cats( get_queried_object_id() );
	$args = array(
		'post_type'      => 'portfolio',
		'posts_per_page' => 6,
	);
	$query = null;
	if ( $portfolio_cats ) {
		$query = new WP_Query( $args + array(
			'tax_query' => array(
				array(
					'taxonomy' => 'portfolio-cat',
					'field'    => 'term_id',
					'terms'    => $portfolio_cats,
				),
			),
		) );
	}
	if ( ! $query || ! $query->have_posts() ) {
		$query = new WP_Query( $args );
	}
?>
<?php if ( $query->have_posts() ) : ?>
<?php $gallery_posts = array(); // работы, для которых нужно модальное окно ?>
<section class="archive-portfolio-section section-portfolio">
	<div class="container">
		<div class="row">
			<div class="col text-center">
				<h2>Последние выполненные работы</h2>
			</div>
		</div>
		<div class="row g-4">
			<?php while ( $query->have_posts() ) : $query->the_post(); $gallery_posts[ get_the_ID() ] = get_the_title(); ?>
			<div class="col-md-6 col-lg-4">
				<div data-bs-toggle="modal" data-bs-target="#portfolioModal<?php echo get_the_ID(); ?>" role="button" tabindex="0">
					<div class="default-card services project-container-2 approximation">
						<img src="<?php echo esc_url( get_post_meta( get_the_ID(), '_img-1', true ) ); ?>" class="img-fluid" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" />
						<h3><?php the_title(); ?></h3>
					</div>
				</div>
			</div>
			<?php endwhile; ?>
		</div>
		<div class="text-center">
			<a href="<?php echo get_post_type_archive_link('portfolio'); ?>" class="btn btn-lg btn-corporate-color-1">Смотреть работы</a>
		</div>
	</div>
</section>
<?php get_template_part( 'template-parts/new-works/works-modals', null, array( 'gallery_posts' => $gallery_posts ) ); ?>
<?php endif; ?>
<?php wp_reset_postdata(); ?>
<!-- /Section Portfolio -->
<?php endif; ?>


<?php get_footer( '1' ); ?>
