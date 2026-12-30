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
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/review-4.webp" alt="Кристина" class="review-photo flex-shrink-0 rounded-circle object-fit-cover bg-white" width="52" height="52" loading="lazy" />
							<div class="review-info">
								<p class="review-title fw-medium">Кристина</p>
								<p class="review-date text-secondary">25 декабря 2026</p>
							</div>
						</div>

						<div class="review-text">
							<p class="review-description text-body-secondary">
								Заказывала мебель в ванну. Все выполнено в срок. Вся команда сотрудников работает как единый механизм. Профессионализм от менеджера до сборщика выше всяких похвал...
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
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/review-5.webp" alt="Антон Б." class="review-photo flex-shrink-0 rounded-circle object-fit-cover bg-white" width="52" height="52" loading="lazy" />
							<div class="review-info">
								<p class="review-title fw-medium">Антон Б.</p>
								<p class="review-date text-secondary">31 октября 2026</p>
							</div>
						</div>

						<div class="review-text">
							<p class="review-description text-body-secondary">
								Отличное место! Заказываем там не первый раз много различной мебели. Дизайнер Ольга быстро спроектировала проект. За что ей огромная благодарность. Вообщем советую. Быстро, качественно, недорого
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
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/review-6.webp" alt="Руслан Аев" class="review-photo flex-shrink-0 rounded-circle object-fit-cover bg-white" width="52" height="52" loading="lazy" />
							<div class="review-info">
								<p class="review-title fw-medium">Руслан Аев</p>
								<p class="review-date text-secondary">22 октября 2026</p>
							</div>
						</div>

						<div class="review-text">
							<p class="review-description text-body-secondary">
								Спасибо всей вашей команде за очередную идеальную кухню! А Ольге отдельное огромное спасибо: с ней процесс вообще не вызывает стресса, всё понятно и спокойно...
								<a href="https://yandex.ru/profile/89191942001" target="_blank">Еще</a>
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
