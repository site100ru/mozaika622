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
			<div class="col-md-6 col-lg-4">
				<a href="#" class="portfolio-item-link" data-bs-toggle="modal" data-bs-target="#orderModal" data-action="gift-plastic-tabletop">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/action-1.webp" class="img-fluid rounded w-100" loading="lazy" alt="При заказе кухни от 100 000 ₽ пластиковая столешница в подарок" />
				</a>
			</div>
			<div class="col-md-6 col-lg-4">
				<a href="#" class="portfolio-item-link" data-bs-toggle="modal" data-bs-target="#orderModal" data-action="repeat-order">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/action-2.webp" class="img-fluid rounded w-100" loading="lazy" alt="На повторный заказ скидка 10%" />
				</a>
			</div>
			<div class="col-md-6 col-lg-4">
				<a href="#" class="portfolio-item-link" data-bs-toggle="modal" data-bs-target="#orderModal" data-action="discount-20">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/action-3.webp" class="img-fluid rounded w-100" loading="lazy" alt="При единовременной покупке кухни и шкафа скидка на общий заказ 20%" />
				</a>
			</div>
		</div>

		<div class="mt-4 text-center">
			<a href="<?php echo home_url('/акции/'); ?>" class="btn btn-lg btn-corporate-color-1 col-12 col-lg-auto">Смотреть акции</a>
		</div>
	</div>
</section>
<!-- /Stocks section -->
