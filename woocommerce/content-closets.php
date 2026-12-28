<?php
/**
 * The template for displaying product content within loops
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

<div class="col-md-6 col-lg-4">
	<div class="approximation project-container-2 rounded project-container-2-square">
		<a href="<?php the_permalink(); ?>" class="woocommerce-LoopProduct-link woocommerce-loop-product__link">
			<?php echo woocommerce_get_product_thumbnail( 'card-square' ); ?>
			<div class="card-wrapper project-container-2-footer">
				<div class="row flex-nowrap align-items-center justify-content-between gap-3 m-0">
					<div class="col-12">
						<h3><?php the_title(); ?></h3>
					</div>
				</div>
			</div>
		</a>
	</div>
</div>
