<?php
	
	/**
	 * Каталог моделей (коллекций) кухонь.
	 * Подключается из woocommerce/taxonomy-product-cat.php для категории «Кухни», если у неё есть подкатегории.
	 *
	 * Карточки — подкатегории категории «Кухни». Всё берётся из админки (Товары → Категории):
	 * название, «Описание», «Миниатюра» и «Подпись стиля» (поле темы, мета nd_style).
	 * Пустые описание и подпись не выводятся; без миниатюры — заглушка WooCommerce.
	 **/

	defined( 'ABSPATH' ) || exit;

	get_header();

	$product_cat = get_queried_object();

	$models = get_terms( array(
		'taxonomy'   => 'product_cat',
		'parent'     => $product_cat->term_id,
		'hide_empty' => true,
	) );

?>


<!-- Home section -->
<section class="site-wrap">
	<div class="jobs-home-section home-bg-models" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/hero.webp)"></div>

	<?php get_template_part( 'template-parts/header-section/header-section' ); ?>

	<div class="container">
		<div class="row align-items-center home-section-height min-home-section-height">
			<div class="col text-center">
				<h1 class="home-title">Каталог<span class="d-lg-none"> моделей</span></h1>
			</div>
		</div>
	</div>
</section>
<!-- /Home section -->


<!-- ARCHIVE MODEL SECTION -->
<section class="archive-product-section cucina-model-section">
	<div class="container-fluid">
		<div class="row mb-3 mb-lg-4">
			<div class="col text-center">
				<h2>Воплотим в жизнь вашу мебельную идею</h2>
			</div>
		</div>
		<div class="row g-4">
			<?php foreach ( $models as $model ) : ?>
			<?php
				// Миниатюра категории, иначе заглушка
				$thumbnail_id = get_term_meta( $model->term_id, 'thumbnail_id', true );
				$image_path   = $thumbnail_id ? wp_get_attachment_image_url( $thumbnail_id, 'large' ) : wc_placeholder_img_src( 'large' );

				// Описание и подпись стиля категории
				$description = $model->description ? nl2br( $model->description ) : '';
				$style       = get_term_meta( $model->term_id, 'nd_style', true );
			?>
			<div class="col-lg-3">
				<div class="approximation project-container-2 model-card">
					<a href="<?php echo get_term_link( $model ); ?>">
						<img src="<?php echo esc_url( $image_path ); ?>" class="img-fluid" alt="<?php echo esc_attr( $model->name ); ?>" loading="lazy" />
						<div class="card-wrapper project-container-2-footer">
							<h3 class="model-card-title d-flex align-items-baseline text-nowrap m-0 fw-normal"><span class="model-card-name fw-medium text-uppercase"><?php echo esc_html( $model->name ); ?></span><?php if ( $style ) : ?><span class="model-card-style fw-medium"><?php echo esc_html( $style ); ?></span><?php endif; ?></h3>
							<?php if ( $description ) : ?>
							<p class="model-card-desc"><?php echo wp_kses_post( $description ); ?></p>
							<?php endif; ?>
						</div>
					</a>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<!-- /ARCHIVE MODEL SECTION -->


<?php get_footer( '1' ); ?>
