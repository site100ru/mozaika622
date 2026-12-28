<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * Страница «Каталог»: карточки категорий мебели.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.4.0
 */

defined( 'ABSPATH' ) || exit;

get_header();

?>


<!-- Home section -->
<section class="site-wrap">
	<div class="jobs-home-section home-bg-models" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/hero.webp)"></div>

	<?php get_template_part( 'template-parts/header-section/header-section' ); ?>

	<div class="container">
		<div class="row align-items-center home-section-height min-home-section-height">
			<div class="col text-center">
				<h1 class="home-title">Каталог</h1>
			</div>
		</div>
	</div>
</section>
<!-- /Home section -->


<!-- ARCHIVE PRODUCT CAT SECTION -->
<section class="archive-portfolio-section ideas-section archive-product-cat-section">
	<div class="container gap-3 gap-lg-4">
		<div class="row">
			<div class="col text-center">
				<h2>Воплотим в жизнь вашу мебельную идею</h2>
			</div>
		</div>
		<div class="row g-4">
			<div class="col-lg-6">
				<div class="ideas-video position-relative d-flex flex-column align-items-start gap-1 h-100 p-3 overflow-hidden bg-secondary-subtle">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/pages/cat-main.webp" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" alt="Мебель на заказ" />
					<span class="position-relative d-lg-none px-2 py-1 rounded-pill bg-white small">Разные стили</span>
					<span class="position-relative d-lg-none px-2 py-1 rounded-pill bg-white small">Современные материалы</span>
					<span class="position-relative d-lg-none px-2 py-1 rounded-pill bg-white small">Надежная фурнитура</span>
				</div>
			</div>
			<div class="col-lg-6 d-flex flex-column gap-4">
				<a href="<?php echo home_url('/product-category/кухни/'); ?>">
					<div class="approximation project-container-2 services">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/pages/cat-kitchen.webp" class="img-fluid" alt="Кухни на заказ по индивидуальным размерам" loading="lazy" />
						<div class="card-wrapper project-container-2-footer">
							<div class="row flex-nowrap align-items-center justify-content-between gap-3 m-0">
								<div class="col">
									<h3>Кухни на заказ по индивидуальным размерам</h3>
								</div>
							</div>
						</div>
					</div>
				</a>
				<a href="<?php echo home_url('/product-category/шкафы/'); ?>">
					<div class="approximation project-container-2 services">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/pages/cat-closet.webp" class="img-fluid" alt="Шкафы-купе и распашные шкафы на заказ" loading="lazy" />
						<div class="card-wrapper project-container-2-footer">
							<div class="row flex-nowrap align-items-center justify-content-between gap-3 m-0">
								<div class="col">
									<h3>Шкафы-купе и распашные шкафы на заказ</h3>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
			<?php /* Скрыто: в этих категориях нет товаров
			<div class="col-lg-6">
				<a href="#">
					<div class="approximation project-container-2 services">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/pages/cat-bedroom.webp" class="img-fluid" alt="Спальни на заказ по индивидуальным размерам" loading="lazy" />
						<div class="card-wrapper project-container-2-footer">
							<div class="row flex-nowrap align-items-center justify-content-between gap-3 m-0">
								<div class="col">
									<h3>Спальни на заказ по индивидуальным размерам</h3>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
			<div class="col-lg-6">
				<a href="#">
					<div class="approximation project-container-2 services">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/pages/cat-kids.webp" class="img-fluid" alt="Детские на заказ по индивидуальным размерам" loading="lazy" />
						<div class="card-wrapper project-container-2-footer">
							<div class="row flex-nowrap align-items-center justify-content-between gap-3 m-0">
								<div class="col">
									<h3>Детские на заказ по индивидуальным размерам</h3>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
			<div class="col-lg-6">
				<a href="#">
					<div class="approximation project-container-2 services">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/pages/cat-living.webp" class="img-fluid" alt="Гостиные на заказ по индивидуальным размерам" loading="lazy" />
						<div class="card-wrapper project-container-2-footer">
							<div class="row flex-nowrap align-items-center justify-content-between gap-3 m-0">
								<div class="col">
									<h3>Гостиные на заказ по индивидуальным размерам</h3>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
			<div class="col-lg-6">
				<a href="#">
					<div class="approximation project-container-2 services">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/pages/cat-bathroom.webp" class="img-fluid" alt="Мебель для ванной комнаты на заказ" loading="lazy" />
						<div class="card-wrapper project-container-2-footer">
							<div class="row flex-nowrap align-items-center justify-content-between gap-3 m-0">
								<div class="col">
									<h3>Мебель для ванной комнаты на заказ</h3>
								</div>
							</div>
						</div>
					</div>
				</a>
			</div>
			*/ ?>
		</div>
	</div>
</section>
<!-- /ARCHIVE PRODUCT CAT SECTION -->


<?php get_footer( '1' ); ?>
