<?php

/**
 * Template: Секция "Интерьер в котором хочется жить" (новый дизайн)
 * Файл: template-parts/gradient-order-section/gradient-order-section.php
 * Описание: Блок с фоновым фото, логотипом и кнопками мессенджеров (Telegram, MAX, WhatsApp).
 *           Ссылки берутся из админки «Внешний вид → Настроить → Контакты»
 *
 * Пример использования:
 * <?php get_template_part('template-parts/gradient-order-section/gradient-order-section'); ?>
 */
?>

<!-- Gradient order section -->
<section class="gradient-order-section" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/home/cta-bg.webp)">
	<div class="container">
		<div class="row g-0">
			<div
				class="col-lg-8 d-flex flex-column align-items-center gap-3 p-3 bg-body-tertiary bg-opacity-75 text-center"
			>
				<img
					src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/logo-green.png"
					class="cta-logo"
					width="229"
					height="70"
					alt="Кухни Мозаика"
				/>
				<h2>Интерьер в котором хочется жить</h2>
				<p class="section-description col-lg-10">
					Проектируем и изготавливаем мебель на заказ. От идеи до установки — под ключ, с заботой о
					вашем пространстве.
				</p>
				<div
					class="d-flex flex-column flex-lg-row align-items-center justify-content-between gap-3 w-100"
				>
					<a
						href="#"
						class="btn btn-lg btn-corporate-color-1 col-12 col-lg-auto"
						data-bs-toggle="modal"
						data-bs-target="#calculatePriceWithDownloadModal"
						>Рассчитать стоимость</a
					>

					<div
						class="cta-messengers d-flex justify-content-between align-self-stretch align-self-lg-center gap-1 px-lg-3 py-lg-2 rounded-pill"
					>
						<a
							href="<?php echo esc_url(mytheme_get_telegram()); ?>"
							target="_blank"
							class="d-flex align-items-center gap-2 px-lg-3 py-lg-2 rounded-pill fw-medium text-body"
						>
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/tg.png" width="30" height="30" alt="" />Telegram
						</a>
						<a
							href="<?php echo esc_url(mytheme_get_max()); ?>"
							target="_blank"
							class="d-flex align-items-center gap-2 px-lg-3 py-lg-2 rounded-pill fw-medium text-body"
						>
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/max.png" width="30" height="30" alt="" />Max
						</a>
						<a
							href="<?php echo esc_url(mytheme_get_whatsapp()); ?>"
							target="_blank"
							class="d-flex align-items-center gap-2 px-lg-3 py-lg-2 rounded-pill fw-medium text-body"
						>
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/wa.png" width="30" height="30" alt="" />Whatsapp
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- /Gradient order section -->
