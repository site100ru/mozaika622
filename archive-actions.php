<?php
	
	/**
	 * Template Name: Акции
	 * Template Post Type: page
	**/
	
	include 'header.php';
	
?>
	
<!-- Home section -->
<section class="site-wrap">
	<div class="jobs-home-section home-bg-models" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/hero.webp)"></div>

	<?php get_template_part( 'template-parts/header-section/header-section' ); ?>

	<div class="container">
		<div class="row align-items-center home-section-height min-home-section-height">
			<div class="col text-center">
				<h1 class="home-title">Акции</h1>
			</div>
		</div>
	</div>
</section>
<!-- /Home section -->


<!-- Archive actions -->
<?php
get_template_part('template-parts/action/action', '', [
    'show_button' => 'false',
    'actions_count' => 'all',
    'bg_color' => '',
    'section_title' => 'Наши акции',
    'card_type' => 'modal',
    'modal_id' => 'actionOrderModal'
]);
?>
<!-- /Archive actions -->


<?php include 'footer-1.php'; ?>