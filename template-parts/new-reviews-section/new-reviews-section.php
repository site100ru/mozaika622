<?php
/**
 * Template: Секция "Отзывы о нас" (новый дизайн)
 * Файл: template-parts/new-reviews-section/new-reviews-section.php
 * Описание: Отдельная секция для отображения отзывов клиентов салона, на мобильных листается слайдером
 */
?>

<!-- Reviews section -->
<section class="reviews-section">
	<div class="container">
		<div class="row">
			<div class="col text-center">
				<h2>Отзывы о нас</h2>
				<p class="section-description col-lg-8 mx-auto mt-2 mt-lg-3">
					Здесь вы можете прочитать отзывы наших клиентов. Мы собрали реальные истории тех, кто уже заказал у нас кухню и остался доволен результатом.
				</p>
			</div>
		</div>

		<div class="scroll-slider mt-4 mt-lg-5">
			<div class="scroll-slider-track row g-4">
				<div class="col-lg-4">
					<div class="review-card d-flex flex-column gap-3 h-100 p-3 bg-body-tertiary">
						<div class="review-rating d-flex gap-1">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
						</div>

						<div class="review-header d-flex align-items-center gap-2">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/review-1.webp" alt="Валерия Козлова" class="review-photo flex-shrink-0 rounded-circle object-fit-cover bg-white" width="52" height="52" loading="lazy" />
							<div class="review-info">
								<p class="review-title fw-medium">Валерия Козлова</p>
								<p class="review-date text-secondary">4 января 2026</p>
							</div>
						</div>

						<div class="review-text">
							<p class="review-description text-body-secondary">
								Отличный магазин! Огромный выбор мебели на любой вкус, цвет и бюджет. Купили кровать - качество сборки и ткани на высоте. Идеально вписался в интерьер, больше спасибо!
							</p>
						</div>
					</div>
				</div>

				<div class="col-lg-4">
					<div class="review-card d-flex flex-column gap-3 h-100 p-3 bg-body-tertiary">
						<div class="review-rating d-flex gap-1">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
						</div>

						<div class="review-header d-flex align-items-center gap-2">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/review-2.webp" alt="Зарина Давлетшина" class="review-photo flex-shrink-0 rounded-circle object-fit-cover bg-white" width="52" height="52" loading="lazy" />
							<div class="review-info">
								<p class="review-title fw-medium">Зарина Давлетшина</p>
								<p class="review-date text-secondary">26 декабря 2025</p>
							</div>
						</div>

						<div class="review-text">
							<p class="review-description text-body-secondary">
								Отличный магазин с большим выбором качественной и стильной мебели. Консультанты помогли подобрать оптимальный вариант, доставка и сборка прошли быстро и аккуратно...
								<a href="https://yandex.ru/profile/89191942001" target="_blank">Еще</a>
							</p>
						</div>
					</div>
				</div>

				<div class="col-lg-4">
					<div class="review-card d-flex flex-column gap-3 h-100 p-3 bg-body-tertiary">
						<div class="review-rating d-flex gap-1">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
						</div>

						<div class="review-header d-flex align-items-center gap-2">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/review-3.webp" alt="Наталия Лисаченко" class="review-photo flex-shrink-0 rounded-circle object-fit-cover bg-white" width="52" height="52" loading="lazy" />
							<div class="review-info">
								<p class="review-title fw-medium">Наталия Лисаченко</p>
								<p class="review-date text-secondary">9 ноября 2025</p>
							</div>
						</div>

						<div class="review-text">
							<p class="review-description text-body-secondary">
								Идеальный магазин мебели. Покупала кухню домой, все рассказали и показали. Персонал очень вежливый. Кухню сделали качественно и красиво. Всем довольна!
							</p>
						</div>
					</div>
				</div>
			</div>

			<div class="d-flex d-lg-none justify-content-end gap-2 mt-3">
				<button type="button" class="scroll-slider-arrow scroll-slider-prev d-inline-flex align-items-center justify-content-center" aria-label="Назад">←</button>
				<button type="button" class="scroll-slider-arrow scroll-slider-next d-inline-flex align-items-center justify-content-center" aria-label="Вперёд">→</button>
			</div>
		</div>

		<div class="reviews-footer d-flex align-items-center justify-content-between justify-content-lg-center gap-3 gap-lg-5 mt-4">
			<div class="d-flex align-items-center gap-3 gap-lg-4">
				<div class="reviews-score d-flex flex-column align-items-center gap-1">
					<span class="display-5 fw-normal lh-1">4.9</span>
					<div class="review-rating d-flex gap-1">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-star.svg" alt="" />
					</div>
				</div>
				<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/yandex.png" class="reviews-yandex" width="111" height="32" alt="Яндекс" />
			</div>
			<a href="https://yandex.ru/profile/89191942001" target="_blank" class="btn btn-lg btn-corporate-color-1">Все отзывы</a>
		</div>
	</div>
</section>
<!-- /Reviews section -->
