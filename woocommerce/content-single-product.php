<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;
global $post;
global $single_product_type; // Вид страницы товара: 'product', 'closet' или 'sale' (определяется в single-product.php)

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked woocommerce_output_all_notices - 10
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}

// Фото товара: основное изображение + галерея, по 3 фото на слайд
$attachment_ids = $product->get_gallery_image_ids();
if ( $product->get_image_id() ) {
	array_unshift( $attachment_ids, $product->get_image_id() );
}
$slides = array_chunk( $attachment_ids, 3 );

// Характеристики (краткое описание товара): каждая строка — отдельный пункт, делятся на две колонки
$short_description = array();
foreach ( preg_split( '/<\/p>|<br\s*\/?>|\R/u', (string) $post->post_excerpt ) as $line ) {
	$line = trim( strip_tags( $line, '<strong><b><em><i><a><span>' ) );
	if ( $line !== '' ) {
		$short_description[] = $line;
	}
}
$short_description_columns = $short_description ? array_chunk( $short_description, (int) ceil( count( $short_description ) / 2 ) ) : array();
?>

<section class="single-product-section">
	<div class="container">
		<?php if ( get_the_content() ) : ?>
		<div class="single-product-text">
			<?php echo str_replace( '<p>', '<p class="mb-0">', wpautop( get_the_content() ) ); ?>
		</div>
		<?php endif; ?>

		<?php if ( $slides ) : ?>
		<div id="carousel-<?php echo esc_attr( $single_product_type ); ?>" class="carousel slide single-product-gallery" data-bs-ride="false" data-bs-interval="false">
			<div class="carousel-inner">
				<?php foreach ( $slides as $index => $slide ) : ?>
				<div class="carousel-item<?php echo $index == 0 ? ' active' : ''; ?>">
					<div class="d-grid gallery-grid">
						<?php foreach ( $slide as $key => $attachment_id ) : ?>
						<div class="gallery-img<?php echo $key == 0 ? ' gallery-img-main' : ''; ?> overflow-hidden">
							<div class="single-product-img h-100" data-bs-toggle="modal" data-bs-target="#productModal" data-photo="<?php echo $index * 3 + $key; ?>" role="button" tabindex="0">
								<img src="<?php echo wp_get_attachment_image_url( $attachment_id, 'full' ); ?>" class="d-block w-100 h-100"<?php echo ( $index == 0 && $key == 0 ) ? '' : ' loading="lazy"'; ?> alt="<?php echo esc_attr( get_the_title() ); ?>" />
							</div>
						</div>
						<?php endforeach; ?>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
			<?php if ( count( $slides ) > 1 ) : ?>
			<div class="gallery-nav d-flex align-items-center justify-content-between">
				<button type="button" class="carousel-control-prev gallery-arrow position-static w-auto" data-bs-target="#carousel-<?php echo esc_attr( $single_product_type ); ?>" data-bs-slide="prev" aria-label="Предыдущий слайд">
					<svg width="21" height="49" viewBox="0 0 21 49" fill="none" aria-hidden="true"><path d="M20 1 1.5 24.5 20 48" stroke="currentColor" stroke-width="1.5"/></svg>
				</button>
				<div class="d-flex flex-column align-items-center gap-2">
					<?php if ( $single_product_type == 'product' ) : ?>
					<span class="gallery-caption small fw-medium text-uppercase"><?php the_title(); ?></span>
					<?php endif; ?>
					<div class="carousel-indicators gallery-dots position-static m-0">
					<?php foreach ( $slides as $index => $slide ) : ?>
					<button type="button" data-bs-target="#carousel-<?php echo esc_attr( $single_product_type ); ?>" data-bs-slide-to="<?php echo $index; ?>"<?php echo $index == 0 ? ' class="active" aria-current="true"' : ''; ?> aria-label="Слайд <?php echo $index + 1; ?>"></button>
					<?php endforeach; ?>
					</div>
				</div>
				<button type="button" class="carousel-control-next gallery-arrow position-static w-auto" data-bs-target="#carousel-<?php echo esc_attr( $single_product_type ); ?>" data-bs-slide="next" aria-label="Следующий слайд">
					<svg width="21" height="49" viewBox="0 0 21 49" fill="none" aria-hidden="true"><path d="M1 1l18.5 23.5L1 48" stroke="currentColor" stroke-width="1.5"/></svg>
				</button>
			</div>
			<?php endif; ?>
		</div>
		<?php endif; ?>

		<?php if ( $short_description_columns ) : ?>
		<div class="single-product-text row gx-4 gy-0">
			<?php foreach ( $short_description_columns as $column ) : ?>
			<div class="col-lg-6">
				<?php foreach ( $column as $line ) : ?>
				<p class="mb-0"><?php echo wp_kses_post( $line ); ?></p>
				<?php endforeach; ?>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>

		<?php if ( $single_product_type != 'product' ) : ?>
		<div class="text-center">
			<button type="button" class="btn btn-lg btn-corporate-color-1" data-bs-toggle="modal" data-bs-target="#orderModal">Отправить заявку</button>
		</div>
		<?php endif; ?>
	</div>
</section>

<?php if ( $slides ) : ?>
<!-- Фото товара: такое же окно, как у работ портфолио. Открывается на выбранном фото (js/theme.js) -->
<div class="modal fade portfolio-modal" id="productModal" tabindex="-1" aria-label="<?php the_title_attribute(); ?>" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered portfolio-modal-dialog">
		<div class="modal-content portfolio-modal-content">
			<button type="button" class="portfolio-modal-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
			<div class="row g-4">
				<div class="col-lg-7">
					<div id="productModalSlides" class="carousel slide portfolio-modal-slider">
						<div class="carousel-inner">
							<?php foreach ( $attachment_ids as $n => $attachment_id ) : ?>
							<div class="carousel-item<?php echo $n ? '' : ' active'; ?>">
								<img src="<?php echo esc_url( wp_get_attachment_image_url( $attachment_id, 'full' ) ); ?>" class="portfolio-modal-img" alt="<?php the_title_attribute(); ?>" loading="lazy" />
							</div>
							<?php endforeach; ?>
						</div>
						<?php if ( count( $attachment_ids ) > 1 ) : ?>
						<button class="photo-arrow photo-arrow-prev" type="button" data-bs-target="#productModalSlides" data-bs-slide="prev" aria-label="Предыдущее фото"></button>
						<button class="photo-arrow photo-arrow-next" type="button" data-bs-target="#productModalSlides" data-bs-slide="next" aria-label="Следующее фото"></button>
						<?php endif; ?>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="portfolio-modal-info">
						<h3 class="portfolio-modal-title"><?php the_title(); ?></h3>
						<?php if ( trim( wp_strip_all_tags( $post->post_content ) ) !== '' ) : ?>
						<?php echo mozaika_portfolio_modal_text( $post->ID ); ?>
						<?php elseif ( $short_description ) : ?>
						<div class="portfolio-modal-text">
							<?php foreach ( $short_description as $line ) : ?>
							<p><?php echo wp_kses_post( $line ); ?></p>
							<?php endforeach; ?>
						</div>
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
<?php endif; ?>


<?php do_action( 'woocommerce_after_single_product' ); ?>
