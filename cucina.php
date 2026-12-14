<?php
	
	/**
	 * Template Name: Кучина
	 * Template Post Type: page
	**/
	
	include 'header.php';
	
?>

<!-- Home section -->
<section class="site-wrap cucina-home-section">
	<div id="cucinaCarousel" class="carousel slide carousel-fade cucina-slider" data-bs-ride="carousel" data-bs-interval="6000">
		<div class="carousel-inner">
			<div class="carousel-item active" data-title="Аккорд" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/hero.webp)"></div>
			<div class="carousel-item" data-title="Джина" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/home/hero-dzhina.webp)"></div>
			<div class="carousel-item" data-title="Афина" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/home/hero-afina.webp)"></div>
			<div class="carousel-item" data-title="Ангора" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/home/hero-angora.webp)"></div>
			<div class="carousel-item" data-title="Артис" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/home/hero-artis.webp)"></div>
			<div class="carousel-item" data-title="Селма" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/home/hero-selma.webp)"></div>
		</div>
	</div>

	<?php get_template_part( 'template-parts/header-section/header-section' ); ?>

	<div class="container">
		<div class="row align-items-center home-section-height">
			<div class="col px-3">
				<div class="cucina-home-content d-flex flex-column align-items-center mw-100 mx-auto text-center">
					<h1 class="home-title">Cucina - мой дом · моя кухня</h1>
					<p class="home-subtitle">Наша мебель в лучших домах Рязани!</p>
					<a href="#quiz" class="btn btn-lg btn-corporate-color-1 mt-5 d-lg-none js-calc col-12 col-lg-auto">Рассчитать стоимость</a>
				</div>
			</div>
		</div>
	</div>

	<div class="cucina-slider-nav position-absolute start-0 end-0 d-none d-lg-block">
		<div class="d-flex align-items-end justify-content-between w-100">
			<button class="carousel-control-prev" type="button" data-bs-target="#cucinaCarousel" data-bs-slide="prev">
				<span class="carousel-control-prev-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Предыдущий слайд</span>
			</button>

			<div class="d-flex flex-column align-items-center gap-2">
				<span class="cucina-slider-caption small fw-medium text-uppercase text-white-50">Аккорд</span>
				<div class="carousel-indicators">
					<button type="button" data-bs-target="#cucinaCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Слайд 1"></button>
					<button type="button" data-bs-target="#cucinaCarousel" data-bs-slide-to="1" aria-label="Слайд 2"></button>
					<button type="button" data-bs-target="#cucinaCarousel" data-bs-slide-to="2" aria-label="Слайд 3"></button>
					<button type="button" data-bs-target="#cucinaCarousel" data-bs-slide-to="3" aria-label="Слайд 4"></button>
					<button type="button" data-bs-target="#cucinaCarousel" data-bs-slide-to="4" aria-label="Слайд 5"></button>
					<button type="button" data-bs-target="#cucinaCarousel" data-bs-slide-to="5" aria-label="Слайд 6"></button>
				</div>
			</div>

			<button class="carousel-control-next" type="button" data-bs-target="#cucinaCarousel" data-bs-slide="next">
				<span class="carousel-control-next-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Следующий слайд</span>
			</button>
		</div>
	</div>
</section>
<!-- /Home section -->

<!-- Первый экран: подпись и точка текущего слайда -->
<script>
	document.addEventListener("DOMContentLoaded", function () {
		const cucinaCarousel = document.getElementById("cucinaCarousel");
		cucinaCarousel.addEventListener("slide.bs.carousel", function (event) {
			const nav = document.querySelector(".cucina-slider-nav");
			nav.querySelector(".cucina-slider-caption").textContent = event.relatedTarget.dataset.title;
			nav.querySelectorAll(".carousel-indicators button").forEach(function (dot, i) {
				dot.classList.toggle("active", i === event.to);
			});
		});
	});
</script>


<!-- Video section -->
<section class="cucina-video-section">
	<div class="container">
		<div class="row mb-3 mb-lg-4">
			<div class="col text-center">
				<h2>Добро пожаловать в официальный салон <br class="d-none d-lg-block" />мебельной фабрики Cucina!</h2>
			</div>
		</div>
		<div class="cucina-video position-relative overflow-hidden">
			<video
				class="cucina-video-media d-block w-100 h-100 object-fit-cover"
				poster="<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/salon-video-poster.webp"
				preload="none"
				playsinline
			>
				<source
					src="https://xn--62-6kca7ahoms.xn--p1ai/wp-content/themes/mozaika-child/video/video-cucina.mp4"
					type="video/mp4"
				/>
			</video>
			<button type="button" class="cucina-video-play position-absolute top-0 start-0 w-100 h-100" aria-label="Смотреть видео"></button>
		</div>
	</div>
</section>

<!-- /Video section -->


<!-- ABOUT SECTION -->
<section class="about-section cucina-about-section">
	<div class="container">
		<div class="row mb-3 mb-lg-4">
			<div class="col text-center">
				<h2>О фабрике Cucina</h2>
			</div>
		</div>
		<div class="row align-items-center about_box">
			<div class="col-12 col-lg-5 description_about">
				<p>
					Наша компания — официальный представитель ульяновской мебельной фабрики Cucina в городе
					Рязань. Мебельная фабрика Cucina — это более 20 лет безупречной репутации на российском
					рынке. Основанное в 2006 году, сегодня предприятие объединяет современное
					автоматизированное производство, передовые европейские технологии и актуальные тренды
					мирового дизайна. Почему клиенты выбирают кухни Cucina:
				</p>
				<h3>Качество без компромиссов:</h3>
				<p>Использование экологичных материалов и надежной фурнитуры от проверенных производителей.</p>
				<h3>Индивидуальное проектирование:</h3>
				<p>Любые конфигурации, цвета и текстуры — от лаконичного минимализма до изысканной классики.</p>
			</div>
			<div class="col-12 col-lg-6 offset-lg-1">
				<div id="aboutCarousel1" class="carousel slide about-slider overflow-hidden">
					<div class="carousel-inner">
						<div class="carousel-item active">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/about-1.webp" class="about-img d-block w-100 object-fit-cover" alt="Кухня Cucina с островом" loading="lazy" />
						</div>
						<div class="carousel-item">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/model-neoclassic.webp" class="about-img d-block w-100 object-fit-cover" alt="Кухня Cucina Neoclassic" loading="lazy" />
						</div>
						<div class="carousel-item">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/model-contempo.webp" class="about-img d-block w-100 object-fit-cover" alt="Кухня Cucina Contempo" loading="lazy" />
						</div>
					</div>
					<button class="photo-arrow photo-arrow-prev" type="button" data-bs-target="#aboutCarousel1" data-bs-slide="prev" aria-label="Предыдущее фото"></button>
					<button class="photo-arrow photo-arrow-next" type="button" data-bs-target="#aboutCarousel1" data-bs-slide="next" aria-label="Следующее фото"></button>
				</div>
			</div>
		</div>
		<div class="row align-items-center about_box">
			<div class="col-12 col-lg-6 order-2 order-lg-first">
				<div id="aboutCarousel2" class="carousel slide about-slider overflow-hidden">
					<div class="carousel-inner">
						<div class="carousel-item active">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/about-2.webp" class="about-img d-block w-100 object-fit-cover" alt="Кухня Cucina в интерьере" loading="lazy" />
						</div>
						<div class="carousel-item">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/model-feel-glam.webp" class="about-img d-block w-100 object-fit-cover" alt="Кухня Cucina Feel Glam" loading="lazy" />
						</div>
						<div class="carousel-item">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/model-wood-inspiration.webp" class="about-img d-block w-100 object-fit-cover" alt="Кухня Cucina Wood Inspiration" loading="lazy" />
						</div>
					</div>
					<button class="photo-arrow photo-arrow-prev" type="button" data-bs-target="#aboutCarousel2" data-bs-slide="prev" aria-label="Предыдущее фото"></button>
					<button class="photo-arrow photo-arrow-next" type="button" data-bs-target="#aboutCarousel2" data-bs-slide="next" aria-label="Следующее фото"></button>
				</div>
			</div>
			<div class="col-12 col-lg-5 offset-lg-1 order-1 order-lg-last description_about">
				<h3>Широкий ассортимент и стили:</h3>
				<p>
					Модели в стилях хай-тек, неоклассика, минимализм, лофт, модерн и классика. Гарантия от
					производителя: строгий контроль качества на каждом этапе изготовления.
				</p>
				<h3>Индивидуальный подход:</h3>
				<p>Разработаем 3D-проект кухни специально под ваши размеры, особенности помещения и бюджет.</p>
				<p>
					Как официальный представитель фабрики Cucina в городе Рязани, мы предлагаем всю линейку
					продукции по фабричным ценам, с официальной гарантией и сервисным обслуживанием «под ключ».
				</p>
			</div>
		</div>
	</div>
</section>
<!-- /ABOUT SECTION -->


<!-- Quiz -->
<div class="nd-quiz">
	<button type="button" class="nd-quiz-close">Вернуться назад</button>
	<?php get_template_part('template-parts/quiz/kitchen/quiz-kitchen'); ?>
</div>
<!-- /Quiz -->


<!-- Action section -->
<section class="cucina-action-section">
	<div class="container">
		<div class="row mb-3 mb-lg-4">
			<div class="col text-center">
				<h2>Наши акции</h2>
			</div>
		</div>
		<div class="row gx-4 gy-3">
			<div class="col-lg-6">
				<a href="#" class="portfolio-item-link" data-bs-toggle="modal" data-bs-target="#orderModal" data-action="cucina-5">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/pages/action-banner-cucina-5.webp" class="img-fluid rounded w-100" width="636" height="424" alt="Скидка 5% на все кухни CUCINA. Срок действия акции с 1 по 31 декабря" loading="lazy" />
				</a>
			</div>
			<div class="col-lg-6">
				<a href="#" class="portfolio-item-link" data-bs-toggle="modal" data-bs-target="#orderModal" data-action="cucina-mdf-10">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/pages/action-banner-mdf-10.webp" class="img-fluid rounded w-100" width="636" height="424" alt="Скидка 10% на кухни с фасадами из МДФ Эмаль. Срок действия акции с 1 по 31 декабря" loading="lazy" />
				</a>
			</div>
		</div>
		<div class="mt-4 text-center">
			<a href="<?php echo home_url('/акции/'); ?>" class="btn btn-lg btn-corporate-color-1 col-12 col-lg-auto">Смотреть акции</a>
		</div>
	</div>
</section>

<!-- /Action section -->


<?php include 'footer-1.php'; ?>