<?php

/**
 * Template: Шапка сайта (новый дизайн)
 * Файл: template-parts/header-section/header-section.php
 * Описание: Шапка с меню, контактами и мессенджерами. Контакты берутся из админки
 *           «Внешний вид → Настроить → Контакты»
 *
 * Параметры:
 * $args['variant'] - 'home' для главной страницы (отличаются только классы мобильного блока контактов), по умолчанию пусто
 *
 * Пример использования:
 * <?php get_template_part('template-parts/header-section/header-section', null, array(
 *     'variant' => 'home'
 * )); ?>
 *
 * Состоит из двух отдельных <header>:
 *   1. <header class="nd-header d-none d-xl-block"> — статичный хедер поверх первого экрана, видим только на xl+.
 *   2. <header id="sliding-header"> — скользящий компактный хедер.
 *      На десктопе выезжает через JS (initHeader) после прокрутки, на мобайле зафиксирован сверху.
 *
 * Пункты меню берутся из области меню «Шапка (новый дизайн)» (nd-header).
 */

$variant = $args['variant'] ?? '';
$img     = get_stylesheet_directory_uri() . '/img/home';

/* --- Пункты меню из админки --- */
$locations = get_nav_menu_locations();
$menu      = wp_get_nav_menu_items( $locations['nd-header'] ?? 0 ) ?: [];

// Отмечаем текущий пункт меню (current-menu-item и т.п.)
if ( $menu ) {
	_wp_menu_item_classes_by_context( $menu );
}

/*
 * Выводит пункты меню.
 * $nav_id — id блока навигации (header-dark-nav / header-sliding-nav), нужен для id выпадающего списка.
 */
$nd_header_menu = function ( $nav_id ) use ( $menu ) {
	foreach ( $menu as $item ) :
		if ( $item->menu_item_parent ) continue; // Вложенные пункты выводятся внутри родителя

		// Вложенные пункты
		$children = [];
		foreach ( $menu as $child ) {
			if ( (int) $child->menu_item_parent === (int) $item->ID ) $children[] = $child;
		}

		$active = ( $item->current || $item->current_item_ancestor || $item->current_item_parent ) ? ' active' : '';
		$target = $item->target ? ' target="' . esc_attr( $item->target ) . '"' : '';
		?>
		<?php if ( $children ) : ?>
			<li class="nav-item dropdown">
				<a class="nav-link dropdown-toggle<?php echo $active; ?>" href="#" id="<?php echo $nav_id; ?>-<?php echo $item->ID; ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?php echo esc_html( $item->title ); ?></a>
				<ul class="dropdown-menu" aria-labelledby="<?php echo $nav_id; ?>-<?php echo $item->ID; ?>">
					<?php foreach ( $children as $child ) : ?>
						<li><a class="dropdown-item<?php echo $child->current ? ' active' : ''; ?>" href="<?php echo esc_url( $child->url ); ?>"<?php echo $child->target ? ' target="' . esc_attr( $child->target ) . '"' : ''; ?>><?php echo esc_html( $child->title ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</li>
		<?php else : ?>
			<li class="nav-item"><a class="nav-link<?php echo $active; ?>" href="<?php echo esc_url( $item->url ); ?>"<?php echo $target; ?>><?php echo esc_html( $item->title ); ?></a></li>
		<?php endif; ?>
	<?php endforeach;
};
?>

<!-- Статичный хедер поверх первого экрана (только xl+) -->
<header class="nd-header d-none d-xl-block">
	<!-- Header nav top -->
	<nav class="header-nav-top navbar navbar-expand-xl d-none d-xl-block py-0">
		<div class="container-fluid nd-px">
			<div class="collapse navbar-collapse">
				<ul class="navbar-nav align-items-center header-top-bar-nav w-100 py-2">
					<?php if ( mytheme_get_address_full() ) : ?>
					<li class="nav-item">
						<a class="nav-link">
							<div class="d-flex align-items-center gap-2">
								<img src="<?php echo $img; ?>/ico-pin-white.svg" alt="" class="mobile-ico" />
								<span class="address-footer"><?php echo esc_html(mytheme_get_address_full()); ?></span>
							</div>
						</a>
					</li>
					<?php endif; ?>
					<?php if ( mytheme_get_job_time() ) : ?>
					<li class="nav-item">
						<a class="nav-link">
							<div class="d-flex align-items-center gap-2">
								<img src="<?php echo $img; ?>/ico-clock-white.svg" alt="" class="mobile-ico" />
								<span class="time-footer"><?php echo esc_html(mytheme_get_job_time()); ?></span>
							</div>
						</a>
					</li>
					<?php endif; ?>
					<li class="nav-item ms-auto">
						<a href="#" class="nav-link top-bar-callback" data-bs-toggle="modal" data-bs-target="#callbackModal">
							<span>Обратный звонок</span>
						</a>
					</li>
				</ul>
			</div>
		</div>
	</nav>
	<!-- /Header nav top -->

	<!-- Header nav bottom -->
	<nav class="header-nav-bottom navbar navbar-expand-xl py-0">
		<div class="container-fluid nd-px">
			<a class="navbar-brand" href="<?php echo home_url( '/' ); ?>">
				<img src="<?php echo $img; ?>/logo-header.png" class="custom-logo d-block h-auto" width="220" height="69" alt="Логотип в шапке" decoding="async" />
			</a>

			<button class="p-0 border-0 navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#header-dark-nav" aria-controls="header-dark-nav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="header-dark-nav">
				<ul id="menu-main-menu" class="navbar-nav align-items-xl-center mx-auto mb-2 mb-xl-0">
					<?php $nd_header_menu( 'header-dark-nav' ); ?>
				</ul>
				<div class="header-contacts d-none d-xl-flex align-items-center gap-3 flex-shrink-0">
					<?php if ( mytheme_get_phone('additional') ) : ?>
					<a class="top-menu-tel top-menu-tel-city" href="tel:<?php echo esc_attr(mytheme_get_phone_link('additional')); ?>"><?php echo esc_html(mytheme_get_phone('additional')); ?></a>
					<?php endif; ?>
					<?php if ( mytheme_get_phone() ) : ?>
					<a class="top-menu-tel" href="tel:<?php echo esc_attr(mytheme_get_phone_link()); ?>"><?php echo esc_html(mytheme_get_phone()); ?></a>
					<?php endif; ?>
					<div class="d-flex align-items-center top-bar-socials gap-2 flex-shrink-0">
						<?php if ( mytheme_get_max() ) : ?>
						<a class="ico-button flex-shrink-0" href="<?php echo esc_url(mytheme_get_max()); ?>" target="_blank">
							<img src="<?php echo $img; ?>/max.png" class="d-block flex-shrink-0" width="40" height="40" alt="Max" />
						</a>
						<?php endif; ?>
						<?php if ( mytheme_get_telegram() ) : ?>
						<a class="ico-button flex-shrink-0" href="<?php echo esc_url(mytheme_get_telegram()); ?>" target="_blank">
							<img src="<?php echo $img; ?>/tg.png" class="d-block flex-shrink-0" width="40" height="40" alt="Telegram" />
						</a>
						<?php endif; ?>
					</div>
				</div>
			</div>

		</div>
	</nav>
	<!-- /Header nav bottom -->
</header>

<!-- Скользящий компактный хедер (на мобайле — основной) -->
<header id="sliding-header" class="shadow">
	<!-- Header nav bottom -->
	<nav class="header-nav-bottom navbar navbar-expand-xl navbar-light py-2 py-xl-1">
		<div class="container">
			<a class="navbar-brand" href="<?php echo home_url( '/' ); ?>">
				<img src="<?php echo $img; ?>/logo-green.png" class="custom-logo d-block h-auto" width="160" height="49" alt="Логотип в шапке" decoding="async" />
			</a>

			<button class="p-0 border-0 navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#header-sliding-nav" aria-controls="header-sliding-nav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="header-sliding-nav">
				<ul id="menu-main-menu-1" class="navbar-nav align-items-xl-center mx-auto mb-2 mb-xl-0">
					<?php $nd_header_menu( 'header-sliding-nav' ); ?>

					<!-- Mobile menu -->
					<li class="nav-item <?php echo $variant === 'home' ? '' : 'd-flex flex-column gap-2 '; ?>d-xl-none">
						<?php if ( mytheme_get_address_full() ) : ?>
						<div class="mobile-bar-time d-flex align-items-center gap-2">
							<img src="<?php echo $img; ?>/ico-pin.svg" class="mobile-menu-ico" alt="" />
							<?php echo esc_html(mytheme_get_address_full()); ?>
						</div>
						<?php endif; ?>
						<?php if ( mytheme_get_phone('additional') ) : ?>
						<a class="nav-link top-menu-tel" href="tel:<?php echo esc_attr(mytheme_get_phone_link('additional')); ?>"><?php echo esc_html(mytheme_get_phone('additional')); ?></a>
						<?php endif; ?>
						<?php if ( mytheme_get_phone() ) : ?>
						<a class="nav-link top-menu-tel" href="tel:<?php echo esc_attr(mytheme_get_phone_link()); ?>"><?php echo esc_html(mytheme_get_phone()); ?></a>
						<?php endif; ?>
						<?php if ( mytheme_get_job_time() ) : ?>
						<div class="mobile-bar-time d-flex align-items-center gap-2">
							<img src="<?php echo $img; ?>/ico-calendar.svg" class="mobile-menu-ico" alt="" />
							<?php echo esc_html(mytheme_get_job_time()); ?>
						</div>
						<?php endif; ?>
					</li>

					<?php if ( mytheme_get_whatsapp() || mytheme_get_telegram() || mytheme_get_max() ) : ?>
					<li class="nav-item d-flex d-xl-none gap-3">
						<?php if ( mytheme_get_whatsapp() ) : ?>
						<a class="ico-button" href="<?php echo esc_url(mytheme_get_whatsapp()); ?>" target="_blank">
							<img src="<?php echo $img; ?>/wa.png" class="d-block" width="40" height="40" alt="WhatsApp" />
						</a>
						<?php endif; ?>
						<?php if ( mytheme_get_telegram() ) : ?>
						<a class="ico-button" href="<?php echo esc_url(mytheme_get_telegram()); ?>" target="_blank">
							<img src="<?php echo $img; ?>/tg.png" class="d-block" width="40" height="40" alt="Telegram" />
						</a>
						<?php endif; ?>
						<?php if ( mytheme_get_max() ) : ?>
						<a class="ico-button" href="<?php echo esc_url(mytheme_get_max()); ?>" target="_blank">
							<img src="<?php echo $img; ?>/max.png" class="d-block" width="40" height="40" alt="Max" />
						</a>
						<?php endif; ?>
					</li>
					<?php endif; ?>

					<li class="nav-item d-xl-none">
						<a class="btn btn-lg btn-corporate-color-1 w-100" href="#" data-bs-toggle="modal" data-bs-target="#callbackModal">Вызвать замерщика</a>
					</li>
					<!-- End mobile menu -->
				</ul>
				<div class="header-contacts d-none d-xl-flex align-items-center gap-3 flex-shrink-0">
					<?php if ( mytheme_get_phone('additional') ) : ?>
					<a class="top-menu-tel top-menu-tel-city" href="tel:<?php echo esc_attr(mytheme_get_phone_link('additional')); ?>"><?php echo esc_html(mytheme_get_phone('additional')); ?></a>
					<?php endif; ?>
					<?php if ( mytheme_get_phone() ) : ?>
					<a class="top-menu-tel" href="tel:<?php echo esc_attr(mytheme_get_phone_link()); ?>"><?php echo esc_html(mytheme_get_phone()); ?></a>
					<?php endif; ?>
					<div class="d-flex align-items-center top-bar-socials gap-2 flex-shrink-0">
						<?php if ( mytheme_get_max() ) : ?>
						<a class="ico-button flex-shrink-0" href="<?php echo esc_url(mytheme_get_max()); ?>" target="_blank">
							<img src="<?php echo $img; ?>/max.png" class="d-block flex-shrink-0" width="40" height="40" alt="Max" />
						</a>
						<?php endif; ?>
						<?php if ( mytheme_get_telegram() ) : ?>
						<a class="ico-button flex-shrink-0" href="<?php echo esc_url(mytheme_get_telegram()); ?>" target="_blank">
							<img src="<?php echo $img; ?>/tg.png" class="d-block flex-shrink-0" width="40" height="40" alt="Telegram" />
						</a>
						<?php endif; ?>
					</div>
				</div>
			</div>

		</div>
	</nav>
	<!-- /Header nav bottom -->
</header>
