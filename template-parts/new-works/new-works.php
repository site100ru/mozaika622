<?php

/**
 * Section New Works
 *
 * Выводит последние работы из портфолио с табами по категориям (новый дизайн)
 *
 * Параметры:
 * $args['section_title'] - заголовок секции, по умолчанию 'Последние выполненные работы'
 * $args['posts_count']   - количество работ в одном табе, по умолчанию 6
 *
 * Пример использования:
 * <?php get_template_part('template-parts/new-works/new-works', null, array(
 *     'section_title' => 'Наши работы',
 *     'posts_count' => 6
 * )); ?>
 */

// Получаем параметры
$section_title = isset($args['section_title']) ? $args['section_title'] : 'Последние выполненные работы';
$posts_count = isset($args['posts_count']) ? $args['posts_count'] : 6;

// Табы — все непустые категории portfolio-cat в порядке добавления в админке
$valid_tabs = get_terms(array(
	'taxonomy' => 'portfolio-cat',
	'hide_empty' => true,
	'orderby' => 'term_id',
));
if (is_wp_error($valid_tabs)) {
	$valid_tabs = array();
}

// Работы, для которых нужно вывести модальное окно с галереей
$gallery_posts = array();
?>

<!-- SECTION NEW WORKS -->
<section class="archive-portfolio-section section-portfolio works-section">
	<div class="container gap-4">
		<div class="row">
			<div class="col text-center">
				<h2><?php echo esc_html($section_title); ?></h2>
				<p class="section-description col-lg-8 mx-auto">
					Проектируем и изготавливаем корпусную мебель с учетом особенностей вашего интерьера. Разумный подход к стоимости и безупречное качество.
				</p>
			</div>
		</div>
		<div class="nav-scroller mb-0 position-relative z-2">
			<ul class="nav tablist justify-content-center d-flex mx-auto my-0 gap-2 gap-lg-4 text-center align-items-center myTab" id="works-tab" role="tablist">
				<?php $tab_index = 0; ?>
				<?php foreach ($valid_tabs as $category): ?>
					<!-- Категория -->
					<li class="nav-item" role="presentation">
						<button class="nav-link<?php echo $tab_index ? '' : ' active'; ?>" id="works-tab-<?php echo $tab_index; ?>-tab" data-bs-toggle="tab" data-bs-target="#works-tab-<?php echo $tab_index; ?>" type="button" role="tab" aria-controls="works-tab-<?php echo $tab_index; ?>" aria-selected="<?php echo $tab_index ? 'false' : 'true'; ?>">
							<?php echo esc_html($category->name); ?>
						</button>
					</li>
					<?php $tab_index++; ?>
				<?php endforeach; ?>

				<!-- Ссылка на каталог -->
				<li class="nav-item" role="presentation">
					<a class="nav-link" href="<?php echo home_url('/каталог/'); ?>">Каталог</a>
				</li>
			</ul>
		</div>

		<!-- Tab Content -->
		<div class="tab-content">
			<?php $tab_index = 0; ?>
			<?php foreach ($valid_tabs as $category): ?>
				<!-- <?php echo esc_html($category->name); ?> -->
				<div class="tab-pane fade<?php echo $tab_index ? '' : ' show active'; ?> scroll-slider" id="works-tab-<?php echo $tab_index; ?>" role="tabpanel" aria-labelledby="works-tab-<?php echo $tab_index; ?>-tab" tabindex="0">
					<div class="scroll-slider-track row g-4">
						<?php
						$args_cat = [
							'post_type' => 'portfolio',
							'posts_per_page' => $posts_count,
							'tax_query' => array(
								array(
									'taxonomy' => 'portfolio-cat',
									'field' => 'term_id',
									'terms' => $category->term_id,
								),
							),
						];
						$category_query = new WP_Query($args_cat);

						while ($category_query->have_posts()) :
							$category_query->the_post();
							$gallery_posts[get_the_ID()] = get_the_title();
						?>
							<div class="col-lg-4">
								<div data-bs-toggle="modal" data-bs-target="#portfolioModal<?php echo get_the_ID(); ?>" role="button" tabindex="0">
									<div class="default-card services project-container-2 approximation">
										<img src="<?php echo esc_url(get_post_meta(get_the_ID(), '_img-1', true)); ?>" class="img-fluid" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy" />
										<h3><?php the_title(); ?></h3>
									</div>
								</div>
							</div>
						<?php endwhile;
						wp_reset_postdata();
						?>
					</div>

					<div class="d-flex d-lg-none justify-content-end gap-2 mt-3">
						<button type="button" class="scroll-slider-arrow scroll-slider-prev d-inline-flex align-items-center justify-content-center" aria-label="Назад">←</button>
						<button type="button" class="scroll-slider-arrow scroll-slider-next d-inline-flex align-items-center justify-content-center" aria-label="Вперёд">→</button>
					</div>

					<div class="mt-3 mt-lg-4 text-center">
						<a href="<?php echo get_term_link($category); ?>" class="btn btn-lg btn-corporate-color-1 col-12 col-lg-auto">Смотреть работы</a>
					</div>
				</div>
				<?php $tab_index++; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<!-- END SECTION NEW WORKS -->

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
	$gallery_text = trim(wp_strip_all_tags(get_post_field('post_content', $gallery_id)));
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
							<?php if ($gallery_text): ?>
								<p class="portfolio-modal-text"><?php echo esc_html($gallery_text); ?></p>
							<?php endif; ?>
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
