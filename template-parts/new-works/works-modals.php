<?php

/**
 * Модальные окна работ портфолио (галерея + описание)
 *
 * $args['gallery_posts'] - массив: ID работы => название
 * Открываются кнопкой с data-bs-target="#portfolioModal{ID}". Подключать вне <section>.
 */

$gallery_posts = isset($args['gallery_posts']) ? $args['gallery_posts'] : array();
?>

<!-- Галереи работ -->
<?php foreach ($gallery_posts as $gallery_id => $gallery_title): ?>
	<?php
	$gallery_images = [];
	for ($i = 1; $i <= 9; $i++) {
		$src = get_post_meta($gallery_id, '_img-' . $i, true);
		if ($src) {
			$gallery_images[] = $src;
		}
	}
	?>
	<div class="modal fade portfolio-modal" id="portfolioModal<?php echo $gallery_id; ?>" tabindex="-1" aria-label="<?php echo esc_attr($gallery_title); ?>" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered portfolio-modal-dialog">
			<div class="modal-content portfolio-modal-content">
				<button type="button" class="portfolio-modal-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
				<div class="row g-4">
					<div class="col-lg-7">
						<div id="portfolioModal<?php echo $gallery_id; ?>Slides" class="carousel slide portfolio-modal-slider">
							<div class="carousel-inner">
								<?php foreach ($gallery_images as $n => $src): ?>
									<div class="carousel-item<?php echo $n ? '' : ' active'; ?>">
										<img src="<?php echo esc_url($src); ?>" class="portfolio-modal-img" alt="<?php echo esc_attr($gallery_title); ?>" loading="lazy" />
									</div>
								<?php endforeach; ?>
							</div>
							<button class="photo-arrow photo-arrow-prev" type="button" data-bs-target="#portfolioModal<?php echo $gallery_id; ?>Slides" data-bs-slide="prev" aria-label="Предыдущее фото"></button>
							<button class="photo-arrow photo-arrow-next" type="button" data-bs-target="#portfolioModal<?php echo $gallery_id; ?>Slides" data-bs-slide="next" aria-label="Следующее фото"></button>
						</div>
					</div>
					<div class="col-lg-5">
						<div class="portfolio-modal-info">
							<h3 class="portfolio-modal-title"><?php echo esc_html($gallery_title); ?></h3>
							<?php echo mozaika_portfolio_modal_text($gallery_id); ?>
							<button type="button" class="btn btn-lg btn-corporate-color-1 portfolio-modal-btn" data-bs-toggle="modal" data-bs-target="#callbackModal">
								Хочу такую же модель
							</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php endforeach; ?>
<!-- /Галереи работ -->
