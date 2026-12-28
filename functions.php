<?php
/* Bootstrap 5 wp_nav_menu walker
class bootstrap_5_wp_nav_menu_walker extends Walker_Nav_menu {
	private $current_item;
	private $dropdown_menu_alignment_values = [
		'dropdown-menu-start',
		'dropdown-menu-end',
		'dropdown-menu-sm-start',
		'dropdown-menu-sm-end',
		'dropdown-menu-md-start',
		'dropdown-menu-md-end',
		'dropdown-menu-lg-start',
		'dropdown-menu-lg-end',
		'dropdown-menu-xl-start',
		'dropdown-menu-xl-end',
		'dropdown-menu-xxl-start',
		'dropdown-menu-xxl-end'
	];

	function start_lvl(&$output, $depth = 0, $args = null) {
		$dropdown_menu_class[] = '';
		foreach($this->current_item->classes as $class) {
			if(in_array($class, $this->dropdown_menu_alignment_values)) {
				$dropdown_menu_class[] = $class;
			}
		}
		$indent = str_repeat("\t", $depth);
		$submenu = ($depth > 0) ? ' sub-menu' : '';
		$output .= "\n$indent<ul class=\"dropdown-menu$submenu " . esc_attr(implode(" ",$dropdown_menu_class)) . " depth_$depth\">\n";
	}

	function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
		
		$this->current_item = $item;

		$indent = ($depth) ? str_repeat("\t", $depth) : '';

		$li_attributes = '';
		$class_names = $value = '';

		$classes = empty($item->classes) ? array() : (array) $item->classes;

		$classes[] = ($args->walker->has_children) ? 'dropdown' : '';
		$classes[] = 'nav-item';
		$classes[] = 'nav-item-' . $item->ID;
		if ($depth && $args->walker->has_children) {
			$classes[] = 'dropdown-menu dropdown-menu-end';
		}

		$class_names =  join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
		$class_names = ' class="' . esc_attr($class_names) . '"';

		$id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args);
		$id = strlen($id) ? ' id="' . esc_attr($id) . '"' : '';
		
		
		$output .= $indent . '<li ' . $id . $value . $class_names . $li_attributes . '>';


		$attributes = !empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
		$attributes .= !empty($item->target) ? ' target="' . esc_attr($item->target) . '"' : '';
		$attributes .= !empty($item->xfn) ? ' rel="' . esc_attr($item->xfn) . '"' : '';
		$attributes .= !empty($item->url) ? ' href="' . esc_attr($item->url) . '"' : '';

		$active_class = ($item->current || $item->current_item_ancestor || in_array("current_page_parent", $item->classes, true) || in_array("current-post-ancestor", $item->classes, true)) ? 'active' : '';
		$nav_link_class = ( $depth > 0 ) ? 'dropdown-item ' : 'nav-link ';
		$attributes .= ( $args->walker->has_children ) ? ' class="'. $nav_link_class . $active_class . ' dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"' : ' class="'. $nav_link_class . $active_class . '"';

		$item_output = $args->before;
		$item_output .= '<a' . $attributes . '>';
		$item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
		$item_output .= '</a>';
		$item_output .= $args->after;
		
		

		$output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
		
		
		// Показываем точки в меню, первый вариант
		$item_title = $item->title;
		$dropdown = in_array( 'dropdown', $classes );
		if ( $item_title == 'Контакты' ) {
			$output .= '
				<li class="nav-item d-none">
					<span class="nav-link">
						<img src="'.get_stylesheet_directory_uri().'/img/ico/menu-decoration-point.svg" alt="">
					</span>
				</li>
			';
		} else if ( $dropdown == false AND $depth == 0 ) {
			$output .= '
				<li class="nav-item d-none d-xl-inline">
					<span class="nav-link">
						<img src="'.get_stylesheet_directory_uri().'/img/ico/menu-decoration-point.svg" alt="">
					</span>
				</li>
			';
		}
	}
}*/

/* Register a new menu *
add_action( 'after_setup_theme', function() {
	register_nav_menus( [
		'main-menu' => 'Main menu',
		'mobail-header-collapse' => 'Mobail header collapse',
		'sliding-header-collapse' => 'Sliding header collapse',
		'contacts-desktop-menu' => 'Contacts desktop menu',
		'footer-right' => 'footer-right',
		'footer-left' => 'footer-left',
		//'menu-main-menu-2' => 'Menu main menu 2',
		//'menu-main-menu-3' => 'Menu main menu 3',
		//'contacts-menu-2' => 'Contacts menu 2',
		//'navbarSupportedContent2' => 'navbarSupportedContent2'

	] );
} );




function remove_wp_footer_credit() {
	remove_action('wp_footer', 'wp_admin_footer'); 
	remove_action('wp_footer', 'twentyseventeen_footer');
}
add_action('init', 'remove_wp_footer_credit');


/* WooCommerce support
add_action( 'after_setup_theme', 'furniture_catalog_add_woocommerce_support' );
function furniture_catalog_add_woocommerce_support() {
	add_theme_support( 'woocommerce' );
} */

/*
 * Change several of the breadcrumb defaults
 
add_filter( 'woocommerce_breadcrumb_defaults', 'jk_woocommerce_breadcrumbs' );
function jk_woocommerce_breadcrumbs() {
	return array(
			'delimiter'   => ' &#47; ',
			'wrap_before' => '<nav class="woocommerce-breadcrumb" itemprop="breadcrumb"><a href="https://мозаика62.рф/"><img src="'.get_stylesheet_directory_uri().'/img/ico/breadcrumbs-icon.svg"></a> / ',
			'wrap_after'  => '</nav>',
			'before'      => '',
			'after'       => '',
			'home'        => _x( 'Home', 'breadcrumb', 'woocommerce' ),
		);
}

/**
// Убираем ссылку на главную страницу сайта в хлебных крошках, чтобы потом подставить вместо этого ссылку с изображением
add_filter( 'woocommerce_breadcrumb_defaults', 'wcc_change_breadcrumb_home_text' );
function wcc_change_breadcrumb_home_text( $defaults ) {
	// Change the breadcrumb home text from 'Home' to 'Apartment'
	$defaults['home'] = null;
	return $defaults;
}


/* Добавляем ссылку на главную страницу магазина в хлебных крошках */
/* Изменил от первоначальной версии *
add_filter( 'woocommerce_get_breadcrumb', function($crumbs, $Breadcrumb){
	//$shop_page_id = wc_get_page_id('shop'); //Get the shop page ID
	// Если это страница магазина, страница архива или таксономии продуктов, то добавляем впереде ссылку на страницу архива продуктов
	if ( is_post_type_archive( 'products' ) OR is_product_taxonomy( 'product-cat' ) ) { //Check we got an ID (shop page is set). Added check for is_shop to prevent Home / Shop / Shop as suggested in comments
		$new_breadcrumb = [
			_x( 'Продукция', 'breadcrumb', 'woocommerce' ), //Title
			get_permalink( wc_get_page_id( 'shop' ) ) // URL
		];
		array_splice( $crumbs, 0, 0, [ $new_breadcrumb ] ); //Insert a new breadcrumb after the 'Home' crumb
	} else if ( is_tax( 'portfolio-cat' ) ) {
		$new_breadcrumb = [
			_x( 'Наши работы', 'breadcrumb', 'woocommerce' ), //Title
			'https://мозаика62.рф/portfolio/' // URL
		];
		array_splice( $crumbs, 0, 1, [ $new_breadcrumb ] ); //Insert a new breadcrumb after the 'Home' crumb
	}
	return $crumbs;
}, 10, 2 );


/* WC 2.6.4: Изменить любой элемент "хлебных крошек" *
add_filter( 'woocommerce_get_breadcrumb', 'my_woocommerce_get_breadcrumb' );
function my_woocommerce_get_breadcrumb($breadcrumb) {
		
		foreach ( $breadcrumb as $key => $crumb ) {
			// заменяем "крошку" корня каталога "Каталог" на "Мой каталог"
			//if ($breadcrumb[$key][0] == 'Каталог') $breadcrumb[$key][0] = 'Мой каталог';
			// заменяем, если в "крошке" название 'Компьютеры Apple'
			if ($breadcrumb[$key][0] == 'Наша продукция') $breadcrumb[$key][0] = 'Продукция';
		}
		
	return $breadcrumb;
}*/

/* Wijet область в сайдбаре *
if ( function_exists( 'register_sidebar' ) ) {
	register_sidebar(
		array(
			'name'          => 'Виджет в сайдбаре', //название виджета в админ-панели
			'id'            => 'wsidebar-1', //идентификатор виджета
			'description'   => 'Показывается в категории Кухни', //описание виджета в админ-панели
			'before_widget' => '<aside id="%1$s" class="widget %2$s">', //открывающий тег виджета с динамичным идентификатором
			'after_widget'  => '<div class="clear"></div></aside>', //закрывающий тег виджета с очищающим блоком
			'before_title'  => '<span class="widget-title">', //открывающий тег заголовка виджета
			'after_title'   => '</span>',//закрывающий тег заголовка виджета
		)
	);

	/* Виджет для шкафов
	register_sidebar(array(
		'name'          => 'Сайдбар Шкафы',
		'id'            => 'wsidebar-2',
		'description'   => 'Показывается в категории Шкафы',
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '<div class="clear"></div></aside>',
		'before_title'  => '<span class="widget-title">',
		'after_title'   => '</span>',
	));*
}
	
	
	

/**
 * Подключение стилей в дочерней теме Mozaika Child
 */

// 1. Отключаем только style.css родительской (если нужно)
add_action("wp_enqueue_scripts", "child_deregister_parent_styles", 0);
function child_deregister_parent_styles()
{
	// Отключаем style.css родительской, если хотим полностью заменить его своим
	wp_dequeue_style("style-css");
}

// 2. Подключаем свои стили
add_action("wp_enqueue_scripts", "child_enqueue_styles", 20);
function child_enqueue_styles()
{
	// Bootstrap НЕ подключаем — используем родительский

	// theme.css родительской темы отключаем — в новом дизайне все стили лежат в css/theme.css дочерней темы
	wp_dequeue_style("themestyle-css");

	// Основной CSS дочерней темы (зависит от родительского Bootstrap)
	if (file_exists(get_stylesheet_directory() . "/css/theme.css")) {
		wp_enqueue_style(
			"child-theme",
			get_stylesheet_directory_uri() . "/css/theme.css",
			["bootstrap-css"], // Зависимость от родительского Bootstrap
			filemtime(get_stylesheet_directory() . "/css/theme.css"),
		);
	}

	// style.css дочерней темы
	if (file_exists(get_stylesheet_directory() . "/style.css")) {
		wp_enqueue_style("child-style", get_stylesheet_directory_uri() . "/style.css", ["child-theme"], filemtime(get_stylesheet_directory() . "/style.css"));
	}

	// Шрифт Inter (новый дизайн)
	wp_enqueue_style("inter-font", "https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap", [], null);
}

/* Фильтр для виджета категорий товаров
function filter_product_categories_widget($list_args)
{
	// Получаем текущую категорию
	if (is_product_category()) {
		$current_cat = get_queried_object();

		// Если это подкатегория, берем родительскую
		if ($current_cat->parent != 0) {
			$parent_cat = get_term($current_cat->parent, 'product_cat');
			$list_args['child_of'] = $parent_cat->term_id;
		} else {
			// Если это родительская категория, показываем её дочерние
			$list_args['child_of'] = $current_cat->term_id;
		}

		// Не показываем пустые категории
		$list_args['hide_empty'] = true;
	}

	return $list_args;
}
add_filter('woocommerce_product_categories_widget_args', 'filter_product_categories_widget');
*/

// КЛАССЫ В BODY_CLASS
// add_filter('body_class', 'custom_body_classes');

// function custom_body_classes($classes) {
// 	// Добавить класс для всех страниц
// 	$classes[] = 'b-new-year';
// 	return $classes;
// }

/*** ДЕЛАЕМ ФАЙЛ ROBOTS.TXT ***/
add_filter("robots_txt", "custom_robots_txt");
function custom_robots_txt($output)
{
	$output = "User-agent: *\n";
	$output .= "Disallow: *?add-to-cart=*\n";
	$output .= "Disallow: *?filter_*\n";
	$output .= "Disallow: *filter_*\n";
	$output .= "Disallow: */page/*\n\n";
	$output .= "Sitemap: https://xn--62-6kca7ahoms.xn--p1ai/sitemap.xml\n"; // мозаика62.рф — в robots.txt кириллица не допускается
	return $output;
}
/*** END ДЕЛАЕМ ФАЙЛ ROBOTS.TXT ***/

/**
 * Описание страницы (meta description) для header.php.
 * Берёт echo_description() родительской темы; если там пусто — «Отрывок» не заполнен — подставляет текст ниже.
 */
function mozaika_meta_description() {
	ob_start();
	echo_description();
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( ob_get_clean() ) ) );

	if ( is_post_type_archive( 'portfolio' ) ) {
		$text = 'Наши работы: фото кухонь и шкафов на заказ, выполненных салоном «Мозаика» в Рязани.';
	} elseif ( is_product_category() ) {
		// Только описание самой категории: родительская тема на сервере приклеивает к нему текст другой категории
		$term = get_queried_object();
		$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $term->description ) ) );
		if ( '' === $text ) {
			$text = $term->name . ' — ' . get_bloginfo( 'name' );
		}
	} elseif ( '' === $text ) {
		$defaults = array(
			'каталог'    => 'Каталог мебели на заказ в Рязани: кухни, шкафы-купе и распашные шкафы по вашим размерам. Салон «Мозаика».',
			'контакты'   => 'Контакты салона мебели «Мозаика» в Рязани: адрес, телефоны и время работы.',
			'распродажа' => 'Распродажа мебели в салоне «Мозаика» в Рязани: кухни и шкафы со скидкой.',
		);
		$slug = is_page() ? urldecode( get_queried_object()->post_name ) : '';
		if ( is_shop() ) {
			$slug = 'каталог';
		}
		$text = $defaults[ $slug ] ?? get_bloginfo( 'name' );
	}

	return $text;
}

/*** Отключаем «Иконку сайта» из админки — фавикон задаётся в header.php ***/
remove_action( 'wp_head', 'wp_site_icon', 99 );

add_action( 'after_setup_theme', function () {
	register_nav_menu( 'nd-header', 'Шапка (новый дизайн)' );
	register_nav_menu( 'nd-footer', 'Подвал (новый дизайн)' );
}, 20 );


function mozaika_job_time_html( $multiline = true ) {
	$lines = preg_split( '/\s*(?:\R|<br\s*\/?>)\s*/i', trim( mytheme_get_job_time() ), -1, PREG_SPLIT_NO_EMPTY );
$lines = array_map( 'esc_html', $lines );
return implode( $multiline ? '<br>' : ' ', $lines );
}

function mozaika_catalog_per_page() {
return (int) apply_filters( 'loop_shop_per_page', wc_get_default_products_per_row() * wc_get_default_product_rows_per_page() );
}


/**
* Поле «Подпись стиля» у категорий товаров (Товары → Категории).
* Выводится рядом с названием на плитке коллекции кухни (woocommerce/archive-kitchen-cat.php).
*/
function mozaika_cat_style_field_html( $term = null ) {
$style = $term ? get_term_meta( $term->term_id, 'nd_style', true ) : '';
$hint = 'Показывается рядом с названием на плитке коллекции, например: Эклектика. Только для подкатегорий «Кухни».';
wp_nonce_field( 'nd_style_save', 'nd_style_nonce' );
if ( $term ) : ?>
<tr class="form-field">
	<th scope="row"><label for="nd_style">Подпись стиля</label></th>
	<td>
		<input type="text" id="nd_style" name="nd_style" value="<?php echo esc_attr( $style ); ?>" />
		<p class="description"><?php echo esc_html( $hint ); ?></p>
	</td>
</tr>
<?php else : ?>
<div class="form-field">
	<label for="nd_style">Подпись стиля</label>
	<input type="text" id="nd_style" name="nd_style" value="" />
	<p class="description"><?php echo esc_html( $hint ); ?></p>
</div>
<?php endif;
}
add_action( 'product_cat_add_form_fields', function () { mozaika_cat_style_field_html(); } );
add_action( 'product_cat_edit_form_fields', function ( $term ) { mozaika_cat_style_field_html( $term ); } );

function mozaika_cat_style_field_save( $term_id ) {
	if ( ! isset( $_POST['nd_style_nonce'] ) || ! wp_verify_nonce( $_POST['nd_style_nonce'], 'nd_style_save' ) ) {
		return;
	}
	update_term_meta( $term_id, 'nd_style', sanitize_text_field( wp_unslash( $_POST['nd_style'] ?? '' ) ) );
}
add_action( 'created_product_cat', 'mozaika_cat_style_field_save' );
add_action( 'edited_product_cat', 'mozaika_cat_style_field_save' );

function mozaika_portfolio_modal_text( $post_id ) {
	$content = get_post_field( 'post_content', $post_id );
	if ( '' === trim( wp_strip_all_tags( $content ) ) ) {
		return '';
	}
	$html = wpautop( do_blocks( $content ) );
	$html = str_replace( '<ul>', '<ul class="portfolio-modal-list">', $html );
	$html = preg_replace( '/<p>(\s*(?:<[^>]+>\s*)*Стоимость)/u', '<p class="portfolio-modal-price">$1', $html );
	return '<div class="portfolio-modal-text">' . wp_kses_post( $html ) . '</div>';
}


/**
 * Поле «Рубрики портфолио» у верхних категорий товаров (Товары → Категории).
 * Задаёт, из каких рубрик портфолио выводить «Последние выполненные работы» на странице товара
 * (woocommerce/single-product.php). Если ничего не отмечено — берётся рубрика с таким же названием.
 */
function mozaika_cat_portfolio_field_html( $term = null ) {
	if ( $term && $term->parent != 0 ) {
		return; // работает только для верхних категорий
	}
	$portfolio_cats = get_terms( array( 'taxonomy' => 'portfolio-cat', 'hide_empty' => false ) );
	if ( is_wp_error( $portfolio_cats ) || ! $portfolio_cats ) {
		return;
	}
	$selected = $term ? array_map( 'intval', (array) get_term_meta( $term->term_id, 'nd_portfolio_cats', true ) ) : array();
	$hint     = 'Из этих рубрик выводятся «Последние выполненные работы» на странице товара (подрубрики включаются автоматически). Если ничего не отмечено — берётся рубрика портфолио с таким же названием, а если её нет (или в ней нет работ) — выводятся просто последние работы. Только для верхних категорий.';

	ob_start();
	wp_nonce_field( 'nd_portfolio_cats_save', 'nd_portfolio_cats_nonce' );
	echo '<input type="hidden" name="nd_portfolio_cats[]" value="0" />';
	foreach ( $portfolio_cats as $pc ) {
		printf(
			'<label style="display:block;margin:0 0 4px%s"><input type="checkbox" name="nd_portfolio_cats[]" value="%d"%s /> %s <span style="color:#888">(%d)</span></label>',
			$pc->parent ? ';padding-left:20px' : '',
			$pc->term_id,
			checked( in_array( $pc->term_id, $selected, true ), true, false ),
			esc_html( $pc->name ),
			$pc->count
		);
	}
	echo '<p class="description">' . esc_html( $hint ) . '</p>';
	$fields = ob_get_clean();

	if ( $term ) : ?>
<tr class="form-field">
	<th scope="row">Рубрики портфолио</th>
	<td><?php echo $fields; ?></td>
</tr>
<?php else : ?>
<div class="form-field">
	<label>Рубрики портфолио</label>
	<?php echo $fields; ?>
</div>
<?php endif;
}
add_action( 'product_cat_add_form_fields', function () { mozaika_cat_portfolio_field_html(); } );
add_action( 'product_cat_edit_form_fields', function ( $term ) { mozaika_cat_portfolio_field_html( $term ); } );

function mozaika_cat_portfolio_field_save( $term_id ) {
	if ( ! isset( $_POST['nd_portfolio_cats_nonce'] ) || ! wp_verify_nonce( $_POST['nd_portfolio_cats_nonce'], 'nd_portfolio_cats_save' ) ) {
		return;
	}
	$ids = array_values( array_filter( array_map( 'intval', (array) ( $_POST['nd_portfolio_cats'] ?? array() ) ) ) );
	if ( $ids ) {
		update_term_meta( $term_id, 'nd_portfolio_cats', $ids );
	} else {
		delete_term_meta( $term_id, 'nd_portfolio_cats' );
	}
}
add_action( 'created_product_cat', 'mozaika_cat_portfolio_field_save' );
add_action( 'edited_product_cat', 'mozaika_cat_portfolio_field_save' );

/**
 * ID рубрик портфолио для товара: по всем его верхним категориям
 * (сначала выбор из поля «Рубрики портфолио», иначе рубрика с таким же названием).
 */
function mozaika_product_portfolio_cats( $product_id ) {
	$ids = array();
	foreach ( wc_get_product_terms( $product_id, 'product_cat' ) as $cat ) {
		$top = $cat;
		while ( $top && ! is_wp_error( $top ) && $top->parent != 0 ) {
			$top = get_term( $top->parent, 'product_cat' );
		}
		if ( ! $top || is_wp_error( $top ) ) {
			continue;
		}
		$chosen = array_filter( array_map( 'intval', (array) get_term_meta( $top->term_id, 'nd_portfolio_cats', true ) ) );
		if ( $chosen ) {
			$ids = array_merge( $ids, $chosen );
		} elseif ( $same = get_term_by( 'name', $top->name, 'portfolio-cat' ) ) {
			$ids[] = $same->term_id;
		}
	}
	return array_values( array_unique( $ids ) );
}

add_filter( 'woocommerce_get_image_size_thumbnail', function () {
	return array( 'width' => 832, 'height' => 0, 'crop' => 0 );
}, 20 );

/* При активации темы WooCommerce в фоне создаёт недостающие миниатюры, включая размеры карточек */
add_filter( 'woocommerce_regenerate_images_intermediate_image_sizes', function ( $sizes ) {
	return array_merge( $sizes, array( 'card-kitchen', 'card-square' ) );
} );
add_action( 'after_switch_theme', function () {
	if ( class_exists( 'WC_Regenerate_Images' ) ) {
		WC_Regenerate_Images::queue_image_regeneration();
	}
}, 20 );

/* Миниатюры карточек каталога под макет, x2 для чёткости: кухни 416×308, остальные разделы 416×416.
   Используются в woocommerce/content-kitchen.php и content-closets.php. */
add_action( 'after_setup_theme', function () {
	add_image_size( 'card-kitchen', 832, 616, true );
	add_image_size( 'card-square', 832, 832, true );
} );


/* Админка, «Наши работы»: фильтр по категории портфолио и колонка с категорией */
add_action( 'restrict_manage_posts', function ( $post_type ) {
	if ( 'portfolio' !== $post_type ) {
		return;
	}
	wp_dropdown_categories( array(
		'taxonomy'        => 'portfolio-cat',
		'name'            => 'portfolio-cat',
		'value_field'     => 'slug',
		'selected'        => get_query_var( 'portfolio-cat' ),
		'show_option_all' => 'Все категории',
		'show_count'      => true,
		'hierarchical'    => true,
		'hide_empty'      => false,
		'orderby'         => 'name',
	) );
} );
add_filter( 'manage_taxonomies_for_portfolio_columns', function ( $taxonomies ) {
	$taxonomies['portfolio-cat'] = 'portfolio-cat';
	return $taxonomies;
} );
add_filter( 'manage_portfolio_posts_columns', function ( $columns ) {
	if ( isset( $columns['taxonomy-portfolio-cat'] ) ) {
		$columns['taxonomy-portfolio-cat'] = 'Категория';
	}
	return $columns;
} );
