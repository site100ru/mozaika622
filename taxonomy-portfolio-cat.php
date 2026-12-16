<?php
	
	/**
	 * Template Name: Архив портфолио по категориям
	 * Template Post Type: portfolio
	 */
	
	include 'header.php';
	
?>

<!-- Home section -->
<section class="site-wrap">
	<div class="jobs-home-section home-bg-models" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/hero.webp)"></div>

	<?php get_template_part( 'template-parts/header-section/header-section' ); ?>

	<div class="container">
		<div class="row align-items-center home-section-height min-home-section-height">
			<div class="col text-center">
				<h1 class="home-title">Наши работы</h1>
			</div>
		</div>
	</div>
</section>
<!-- /Home section -->

<!-- Portfolio -->
<section class="archive-portfolio-section section-portfolio">
	<div class="container">
		<div class="row">
			<div class="col text-center">
				<h2>Последние выполненные работы</h2>
			</div>
		</div>
		<div class="nav-scroller mb-0 position-relative z-2">
			<ul class="nav tablist justify-content-center d-flex mx-auto my-0 gap-2 gap-lg-4 text-center align-items-center myTab" id="portfolioTab" role="tablist">
				<?php
					$obj = get_queried_object();
					$current_category_name = $obj->name;

					$args = [
						'taxonomy' => [ 'portfolio-cat' ],
						'orderby'  		=> 'slug',
						'order'    		=> 'ASC',
					];
					
					$terms = get_terms( $args );
					$count = 0;
					
					foreach( $terms as $term ) { ?>
						<li class="nav-item" role="presentation">
							<button class="nav-link<?php if ( $current_category_name == $term->name ) { echo ' active'; } ?>" id="portfolioTab-<?php echo $count; ?>-tab" data-bs-toggle="tab" data-bs-target="#portfolioTab-<?php echo $count; ?>" type="button" role="tab" aria-controls="portfolioTab-<?php echo $count; ?>" aria-selected="<?php if ( $current_category_name == $term->name ) { echo 'true'; } else { echo 'false'; } ?>">
								<?php echo $term->name; ?>
							</button>
						</li>
					<?php $count = $count + 1; }
				?>
			</ul>
		</div>

		<div class="tab-content">
			<?php
				$count = 0;
				
				foreach( $terms as $term ) { ?>
					<div class="tab-pane fade<?php if ( $current_category_name == $term->name ) { echo ' show active'; } ?>" id="portfolioTab-<?php echo $count; ?>" role="tabpanel" aria-labelledby="portfolioTab-<?php echo $count; ?>-tab" tabindex="0">
						<div class="row g-4">
							<?php
								$args = [
									'post_type'      => 'portfolio',
									'numberposts' 	 => 999,
									'posts_per_page' => 999,
									'portfolio-cat'  => $term->slug
								];
								
								$query = new WP_Query( $args );
								while( $query->have_posts() ) : $query->the_post(); ?>
									<div class="col-md-6 col-lg-4">
										<div data-bs-toggle="modal" data-bs-target="#portfolioModal<?php echo $post->ID; ?>" role="button" tabindex="0" style="cursor: pointer;">
											<div class="default-card services project-container-2 approximation">
												<img src="<?php echo get_post_meta($post->ID, '_img-1' )[0]; ?>" class="img-fluid" alt="<?php the_title_attribute(); ?>" loading="lazy" />
												<h3><?php the_title(); ?></h3>
											</div>
										</div>
									</div>
								<?php endwhile;
								
								wp_reset_postdata();
							?>
						</div>
					</div>
				<?php $count = $count + 1; }
			?>
		</div>
	</div>
</section>
<!-- /Portfolio -->

<!-- Portfolio modals -->
<?php
	$args = [
		'post_type'      => 'portfolio',
		'numberposts' 	 => 999,
		'posts_per_page' => 999
	];
	
	$query = new WP_Query( $args );
	while( $query->have_posts() ) : $query->the_post(); ?>
		<div class="modal fade portfolio-modal" id="portfolioModal<?php echo $post->ID; ?>" tabindex="-1" aria-label="<?php the_title_attribute(); ?>" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered portfolio-modal-dialog">
				<div class="modal-content portfolio-modal-content">
					<button type="button" class="portfolio-modal-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
					<div class="row g-4">
						<div class="col-lg-7">
							<div id="portfolioModal<?php echo $post->ID; ?>Slides" class="carousel slide portfolio-modal-slider">
								<div class="carousel-inner">
									<?php
										$count2 = 0;
										for ( $i=1; $i<=9; $i++ ) {
											if ( get_post_meta($post->ID, '_img-'.$i ) ) { ?>
												<div class="carousel-item<?php if ( $count2 == 0 ) echo ' active'; ?>">
													<img src="<?php echo get_post_meta($post->ID, '_img-'.$i )[0]; ?>" class="portfolio-modal-img" alt="<?php the_title_attribute(); ?>" loading="lazy" />
												</div>
											<?php $count2 = $count2 + 1; }
										}
									?>
								</div>
								<button class="photo-arrow photo-arrow-prev" type="button" data-bs-target="#portfolioModal<?php echo $post->ID; ?>Slides" data-bs-slide="prev" aria-label="Предыдущее фото"></button>
								<button class="photo-arrow photo-arrow-next" type="button" data-bs-target="#portfolioModal<?php echo $post->ID; ?>Slides" data-bs-slide="next" aria-label="Следующее фото"></button>
							</div>
						</div>
						<div class="col-lg-5">
							<div class="portfolio-modal-info">
								<h3 class="portfolio-modal-title"><?php the_title(); ?></h3>
								<?php echo mozaika_portfolio_modal_text( get_the_ID() ); ?>
								<button type="button" class="btn btn-lg btn-corporate-color-1 portfolio-modal-btn" data-bs-toggle="modal" data-bs-target="#callbackModal">
									Хочу такую же модель
								</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	<?php endwhile;
	
	wp_reset_postdata();
?>
<!-- /Portfolio modals -->

<?php include 'footer-1.php'; ?>
