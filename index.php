<?php
/**
 * Template Name: Главная
 * Template Post Type: page
 */
test
include 'header.php';
?>

<!-- Hero -->
<?php get_template_part('template-parts/hero/hero'); ?>
<!-- /Hero -->

<!-- Ideas section -->
<section class="archive-portfolio-section ideas-section">
	<div class="container gap-3 gap-lg-4">
		<div class="row">
			<div class="col text-center">
				<h2>Воплотим в жизнь вашу мебельную идею</h2>
			</div>
		</div>
		<div class="row g-4">
			<div class="col-lg-6">
				<div
					class="ideas-video position-relative d-flex flex-column align-items-start gap-1 h-100 p-3 overflow-hidden bg-secondary-subtle"
				>
					<video
						class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
						src="<?php echo get_stylesheet_directory_uri(); ?>/video/kitchen-aurora.mp4"
						poster="<?php echo get_stylesheet_directory_uri(); ?>/img/home/kitchen-aurora-poster.webp"
						autoplay
						muted
						loop
						playsinline
						preload="metadata"
					></video>
				</div>
			</div>

			<div class="col-lg-6 d-flex flex-column gap-4">
				<a href="<?php echo home_url('/product-category/кухни/'); ?>">
					<div class="approximation project-container-2 services">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/idea-2.webp" class="img-fluid" alt="" />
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
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/idea-3.webp" class="img-fluid" alt="" />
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
		</div>
		<a href="#quiz" class="btn btn-lg btn-corporate-color-1 d-flex d-lg-none mt-2 js-calc">Рассчитать стоимость</a>
	</div>
</section>
<!-- /Ideas section -->

<!-- Quiz -->
<div class="nd-quiz">
	<button type="button" class="nd-quiz-close">Вернуться назад</button>
	<?php get_template_part('template-parts/quiz/quiz'); ?>
</div>
<!-- /Quiz -->

<!-- Works section -->
<?php get_template_part('template-parts/new-works/new-works', null, array(
	'section_title' => 'Последние выполненные работы',
	'posts_count' => 6
)); ?>
<!-- /Works section -->

<!-- About section -->
<section class="about-section">
	<div class="container">
		<div class="row">
			<div class="col text-center">
				<h2 class="mb-3 mb-lg-4">О нас</h2>
			</div>
		</div>
		<div class="row g-4 about_box">
			<div class="col-lg-5">
				<div class="row g-2">
					<div class="col-12">
						<div class="about-photo ratio">
							<img
								src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/about-1.webp"
								class="object-fit-cover"
								loading="lazy"
								alt="Салон Мозаика"
							/>
						</div>
					</div>
					<div class="col-6 d-none d-lg-block">
						<div class="about-photo-small ratio">
							<img
								src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/about-2.webp"
								class="object-fit-cover"
								loading="lazy"
								alt="Кухня в салоне"
							/>
						</div>
					</div>
					<div class="col-6 d-none d-lg-block">
						<div class="about-photo-small ratio">
							<img
								src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/about-3.webp"
								class="object-fit-cover"
								loading="lazy"
								alt="Подбор материалов"
							/>
						</div>
					</div>
				</div>
			</div>

			<div class="col-lg-7 d-flex flex-column gap-4">
				<div class="description_about d-flex flex-column gap-3 gap-lg-4 text-body-secondary">
					<p>
						Мы верим, что кухня — это не просто набор шкафов и столешница. Это сердце дома,
						место, где начинаются уютные завтраки и собираются самые близкие люди. Именно
						поэтому с 2017 года студия «Мозаика» помогает нашим клиентам воплощать в жизнь кухни
						их мечты.
					</p>

					<button
						type="button"
						class="read-more collapsed d-flex d-lg-none align-items-center align-self-start fs-6 fw-medium text-success"
						data-bs-toggle="collapse"
						data-bs-target="#about-hidden"
						aria-controls="about-hidden"
						aria-expanded="false"
					>
						<span class="read-more-closed">Читать дальше</span>
						<span class="read-more-opened">Свернуть</span>
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-chevron.svg" width="24" height="24" alt="" />
					</button>

					<div class="collapse d-lg-block" id="about-hidden">
						<div class="d-flex flex-column gap-3 gap-lg-4">
							<div class="d-flex flex-column gap-3">
								<h3 class="fw-semibold text-body">Почему нам доверяют?</h3>
								<div class="trust-item d-flex gap-3">
									<img
										src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-trust-1.svg"
										class="flex-shrink-0"
										width="40"
										height="40"
										alt=""
									/>
									<div>
										<h4 class="mb-2 fw-medium text-success">
											Официальное качество
										</h4>
										<p>
											Мы являемся официальным представителем мебельной фабрики
											«Cucina» (г.&nbsp;Ульяновск). Это значит, что вы получаете
											мебель заводского качества с гарантией надежности и
											долговечности.
										</p>
									</div>
								</div>
								<div class="trust-item d-flex gap-3">
									<img
										src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-trust-2.svg"
										class="flex-shrink-0"
										width="40"
										height="40"
										alt=""
									/>
									<div>
										<h4 class="mb-2 fw-medium text-success">
											Индивидуальный подход
										</h4>
										<p>
											Мы не работаем по шаблонам. Каждая кухня в «Мозаике» создается
											по вашим размерам, с учетом особенностей планировки и ваших
											личных предпочтений. Сложные углы, нестандартные ниши или
											необычные дизайнерские решения — для нас это не проблема, а
											интересная задача.
										</p>
									</div>
								</div>
								<div class="trust-item d-flex gap-3">
									<img
										src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-trust-3.svg"
										class="flex-shrink-0"
										width="40"
										height="40"
										alt=""
									/>
									<div>
										<h4 class="mb-2 fw-medium text-success">
											Свобода выбора
										</h4>
										<p>
											В нашем каталоге представлен огромный выбор материалов, фактур и
											цветовых решений. Мы подберем идеальный вариант под любой бюджет
											— от лаконичных и доступных моделей до премиальных решений.
										</p>
									</div>
								</div>
							</div>
							<p>
								За годы работы мы поняли главное: идеальная кухня — это та, которая создана
								специально для вас. Приходите в студию «Мозаика», и давайте вместе
								спроектируем пространство, в котором вам будет по-настоящему комфортно.
							</p>
						</div>
					</div>
				</div>

				<div class="about-stats d-flex gap-2 gap-lg-4 text-body-secondary">
					<div class="col d-flex flex-column ps-2 border-start">
						<strong class="display-1 fw-normal lh-1 text-success">&gt;2000</strong>
						<span>Проектов</span>
					</div>
					<div class="col d-flex flex-column ps-2 border-start">
						<strong class="display-1 fw-normal lh-1 text-success"
							>24<small class="fs-1">/7</small></strong
						>
						<span>Поддержка</span>
					</div>
					<div class="col d-flex flex-column ps-2 border-start">
						<strong class="display-1 fw-normal lh-1 text-success"
							>9<small class="fs-1">+</small></strong
						>
						<span>лет опыта</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- /About section -->

<!-- Gradient order section -->
<?php get_template_part('template-parts/gradient-order-section/gradient-order-section'); ?>
<!-- /Gradient order section -->

<!-- Reviews section -->
<?php get_template_part('template-parts/new-reviews-section/new-reviews-section'); ?>
<!-- /Reviews section -->

<!-- Work steps -->
<?php get_template_part('template-parts/new-steps/new-steps'); ?>
<!-- /Work steps -->

<!-- Stocks section -->
<?php get_template_part('template-parts/new-action/new-action'); ?>
<!-- /Stocks section -->

<!-- FAQ section -->
<?php get_template_part('template-parts/new-faq/new-faq'); ?>
<!-- /FAQ section -->

<!-- Order section -->
<?php get_template_part('template-parts/order-section/order-section'); ?>
<!-- /Order section -->

<?php include 'footer-1.php'; ?>
