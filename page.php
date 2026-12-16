<?php

	/**
	 * Обычная страница (политика, соглашение, оферта и т. п.) в новом дизайне.
	 * Используется для всех страниц без выбранного шаблона — иначе WordPress берёт index.php (главную).
	 */

	include __DIR__ . '/header.php';

?>

<!-- Home section -->
<section class="site-wrap">
	<div class="jobs-home-section home-bg-models" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/hero.webp)"></div>

	<?php get_template_part( 'template-parts/header-section/header-section' ); ?>

	<div class="container">
		<div class="row align-items-center home-section-height min-home-section-height">
			<div class="col text-center">
				<h1 class="home-title"><?php the_title(); ?></h1>
			</div>
		</div>
	</div>
</section>
<!-- /Home section -->


<!-- Content -->
<section class="bg-white py-5">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-10 col-xl-9 page-content">
				<?php
					while ( have_posts() ) {
						the_post();
						the_content();
					}
				?>
			</div>
		</div>
	</div>
</section>
<!-- /Content -->


<?php include __DIR__ . '/footer-1.php'; ?>
