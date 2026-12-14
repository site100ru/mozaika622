<?php
/**
 * Карточка товара на странице «Распродажа» (archive-sale.php)
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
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

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>

<?php
// Вторая картинка (показывается при наведении) — первое фото из галереи товара
$attachment_ids = $product->get_gallery_image_ids();
$image_default  = get_the_post_thumbnail_url( get_the_ID(), 'woocommerce_thumbnail' );
$image_hover    = $attachment_ids ? wp_get_attachment_image_url( $attachment_ids[0], 'woocommerce_thumbnail' ) : $image_default;
?>
<div class="col-md-6 col-lg-4">
	<a href="<?php the_permalink(); ?>">
		<div class="default-card services approximation hover-image-card">
			<div class="image-wrapper">
				<img src="<?php echo esc_url( $image_default ); ?>" class="img-fluid image-default" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" />
				<img src="<?php echo esc_url( $image_hover ); ?>" class="img-fluid image-hover" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" />
			</div>
			<div class="card-wrapper project-container-2-footer">
				<div class="row flex-nowrap align-items-center justify-content-between gap-3 m-0">
					<div class="col-12">
						<h3><?php the_title(); ?></h3>
					</div>
					<?php if ( $product->get_regular_price() ) : ?>
					<div class="col-12 pc-sell">
						<h3>
							<?php if ( $product->is_on_sale() ) : ?>
							<span class="price"><del><?php echo number_format( (float) $product->get_regular_price(), 0, ',', '.' ); ?></del> <ins><?php echo number_format( (float) $product->get_sale_price(), 0, ',', '.' ); ?></ins></span>
							<?php else : ?>
							<span class="price"><ins><?php echo number_format( (float) $product->get_regular_price(), 0, ',', '.' ); ?></ins></span>
							<?php endif; ?>
						</h3>
					</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</a>
</div>
