<?php
/**
 * Template: Первый экран главной страницы (новый дизайн)
 * Файл: template-parts/hero/hero.php
 * Описание: Шапка + карусель с подписью слайда и навигацией по категориям
 */
?>

<!-- Hero -->
<section class="main-home-section position-relative">
	<!-- Header -->
	<?php get_template_part( 'template-parts/header-section/header-section', null, [ 'variant' => 'home' ] ); ?>
	<!-- /Header -->

	<div id="homeCarousel" class="carousel slide carousel-fade home-carousel" data-bs-ride="carousel" data-bs-interval="6000" data-bs-pause="false">
		<div class="carousel-inner position-absolute top-0 end-0 bottom-0 start-0 z-0">
			<div class="carousel-item active" data-title="Джина" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/home/hero-dzhina.webp)"></div>
			<div class="carousel-item" data-title="Аккорд" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/home/hero-akkord.webp)"></div>
			<div class="carousel-item" data-title="Афина" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/home/hero-afina.webp)"></div>
			<div class="carousel-item" data-title="Ангора" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/home/hero-angora.webp)"></div>
			<div class="carousel-item" data-title="Артис" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/home/hero-artis.webp)"></div>
			<div class="carousel-item" data-title="Селма" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/home/hero-selma.webp)"></div>
		</div>

		<div class="container position-relative z-1 px-3">
			<div class="row align-items-center home-section-height">
				<div class="col text-center">
					<h1 class="home-title m-0">
						Корпусная мебель по индивидуальным размерам на заказ от производителя
					</h1>
					<p class="home-subtitle">
						Изготовим качественную корпусную мебель с учётом ваших пожеланий и особенностей помещения по
						разумной цене! Рассчитаем стоимость за 15 минут.
					</p>
					<a href="#quiz" class="btn btn-lg btn-corporate-color-1 mt-5 js-calc col-12 col-lg-auto">Рассчитать стоимость</a>
				</div>
			</div>
		</div>

		<div class="home-carousel-footer position-relative z-1 d-none d-lg-flex flex-column align-items-center gap-5 w-100 mt-auto">
			<div class="d-flex align-items-end justify-content-between w-100">
				<button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
					<span class="carousel-control-prev-icon" aria-hidden="true"></span>
					<span class="visually-hidden">Предыдущий слайд</span>
				</button>

				<div class="d-flex flex-column align-items-center gap-2">
					<span class="home-carousel-caption small fw-medium text-uppercase text-white-50">Джина</span>
					<div class="carousel-indicators">
						<button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Слайд 1"></button>
						<button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="1" aria-label="Слайд 2"></button>
						<button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="2" aria-label="Слайд 3"></button>
						<button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="3" aria-label="Слайд 4"></button>
						<button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="4" aria-label="Слайд 5"></button>
						<button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="5" aria-label="Слайд 6"></button>
					</div>
				</div>

				<button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
					<span class="carousel-control-next-icon" aria-hidden="true"></span>
					<span class="visually-hidden">Следующий слайд</span>
				</button>
			</div>

			<nav class="home-categories d-flex align-items-center gap-4 p-1 border border-white border-opacity-75 rounded-pill small fw-medium text-uppercase">
				<a href="<?php echo home_url('/product-category/кухни/'); ?>" class="d-flex align-items-center px-4 py-3 rounded-pill active">Кухни</a>
				<a href="<?php echo home_url('/product-category/шкафы/'); ?>" class="d-flex align-items-center px-4 py-3 rounded-pill">Шкафы</a>
				<?php /* Скрыто: в категории нет товаров
				<a href="<?php echo home_url('/product-category/гардеробные/'); ?>" class="d-flex align-items-center px-4 py-3 rounded-pill">Гардеробные</a>
				*/ ?>
				<a href="<?php echo home_url('/каталог/'); ?>" class="link-arrow d-flex align-items-center gap-3 px-4 py-3 rounded-pill">Весь каталог</a>
			</nav>
		</div>
	</div>
</section>
<!-- /Hero -->

<script>
	// Подпись текущего слайда первого экрана
	document.addEventListener('DOMContentLoaded', function () {
		const homeCarousel = document.getElementById("homeCarousel");
		homeCarousel.addEventListener("slide.bs.carousel", function (event) {
			homeCarousel.querySelector(".home-carousel-caption").textContent = event.relatedTarget.dataset.title;
		});
	});
</script>
