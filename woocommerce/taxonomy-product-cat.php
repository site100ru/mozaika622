<?php
/**
 * The Template for displaying products in a product category. Simply includes the archive template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/taxonomy-product-cat.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     4.7.0
 */

if (!defined('ABSPATH')) {
    exit;
}


$product_cat = get_queried_object();

// Корневая категория
$root_cat = $product_cat;
while ($root_cat && $root_cat->parent != 0) {
    $root_cat = get_term($root_cat->parent, 'product_cat');
}

if ($root_cat && $root_cat->name == 'Кухни') {
    // У «Кухонь» есть коллекции — на корневой странице показываем каталог моделей
    $product_cat_children = get_terms(array(
        'taxonomy'   => 'product_cat',
        'parent'     => $product_cat->term_id,
        'hide_empty' => true,
    ));
    if ($product_cat->parent == 0 && !is_wp_error($product_cat_children) && $product_cat_children) {
        include get_stylesheet_directory() . '/woocommerce/archive-kitchen-cat.php';
    } else {
        include get_stylesheet_directory() . '/woocommerce/archive-kitchen.php';
    }
} else {
    // Все остальные категории (шкафы, гардеробные, спальни…) — как «Шкафы»
    include get_stylesheet_directory() . '/woocommerce/archive-closets.php';
}
?>