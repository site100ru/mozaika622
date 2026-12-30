<?php
/**
 * Template: Секция "Наши акции" (новый дизайн)
 * Файл: template-parts/new-action/new-action.php
 * Описание: Баннеры акций на главной, по клику открывается модальное окно заявки
 */
?>

<!-- Stocks section -->
<section class="archive-portfolio-section archive-portfolio stocks-section">
	<div class="container">
		<div class="row">
			<div class="col text-center">
				<h2 class="mb-3 mb-lg-4">Наши акции</h2>
			</div>
		</div>
		<div class="row gx-4 gy-3">
			<div class="col-md-6">
				<a href="#" class="portfolio-item-link" data-bs-toggle="modal" data-bs-target="#orderModal" data-action="cucina-5">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/actions/action-1.webp?v=2" class="img-fluid rounded w-100" width="636" height="424" loading="lazy" alt="Скидка 5% на все кухни CUCINA. Акция действует до 31 января" />
				</a>
			</div>
			<div class="col-md-6">
				<a href="#" class="portfolio-item-link" data-bs-toggle="modal" data-bs-target="#orderModal" data-action="cucina-mdf-10">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/actions/action-2.webp?v=2" class="img-fluid rounded w-100" width="636" height="424" loading="lazy" alt="Скидка 10% на кухни с фасадами из МДФ Эмаль. Срок действия акции с 1 по 31 января" />
				</a>
			</div>
		</div>

		<div class="mt-4 text-center">
			<a href="<?php echo home_url('/акции/'); ?>" class="btn btn-lg btn-corporate-color-1 col-12 col-lg-auto">Смотреть акции</a>
		</div>
	</div>
</section>
<!-- /Stocks section -->
