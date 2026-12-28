<?php
/*
 * Шаблон шапки сайта (новый дизайн).
 *
 * Подключается через get_template_part( 'template-parts/header-section/header-section', null, ['variant' => 'home'] ).
 * Если $args['variant'] === 'home' — главная страница (отличаются только классы мобильного блока контактов).
 * На остальных страницах variant не передаётся.
 *
 * Структура файла:
 *   1. Переменные с контактными данными из настроек темы
 *   2. Аргументы wp_nav_menu (общие для обеих навигаций)
 *   3. $mobile_menu     — дополнительные пункты в конце мобильного дропдауна (d-xl-none)
 *   4. $header_contacts — телефоны и мессенджеры справа от меню (xl+)
 *   5. Статичный хедер поверх первого экрана (только xl+)
 *   6. Скользящий #sliding-header (на мобайле — основной)
 */

/* --- Вариант хедера, переданный через $args --- */
$variant = $args['variant'] ?? '';
$is_home = $variant === 'home';

/* --- Контактные данные из настроек темы (Customizer) --- */
$main_phone      = mytheme_get_phone('main');
$main_phone_link = mytheme_get_phone_link('main');
$add_phone       = mytheme_get_phone('additional');
$add_phone_link  = mytheme_get_phone_link('additional');
$address         = mytheme_get_address_full();
$job_time        = mytheme_get_job_time();
$job_time_html   = mozaika_job_time_html(false); // Уже экранировано, в одну строку
$telegram        = mytheme_get_telegram();
$whatsapp        = mytheme_get_whatsapp();
$max_link        = mytheme_get_max();

/* --- Путь к папке с картинками нового дизайна --- */
$img = get_stylesheet_directory_uri() . '/img/home/';

/*
 * Базовые аргументы для wp_nav_menu.
 * Используются в обеих навигациях.
 * items_wrap дополняется индивидуально в каждом вызове.
 * Walker подключается из родительской темы.
 */
$nav_menu_args = [
	'theme_location' => 'nd-header',
	'container'      => false,
	'menu_class'     => '',
	'fallback_cb'    => '__return_false',
	'depth'          => 2,
	'walker'         => new bootstrap_5_wp_nav_menu_walker(),
];


/*
 * ── $mobile_menu ────────────────────────────────────────────────────────────
 * Дополнительные <li> в конце раскрытого мобильного меню (видны только < xl).
 * Вставляются в items_wrap после пунктов из меню через админку.
 * Содержит: адрес + телефоны + часы, иконки мессенджеров, кнопку «Вызвать замерщика».
 * ────────────────────────────────────────────────────────────────────────────
 */
ob_start(); ?>

<li class="nav-item <?= $is_home ? '' : 'd-flex flex-column gap-2 ' ?>d-xl-none">
	<?php if ($address): ?>
	<div class="mobile-bar-time d-flex align-items-center gap-2">
		<img src="<?= $img ?>ico-pin.svg" class="mobile-menu-ico" alt="" />
		<?= esc_html($address) ?>
	</div>
	<?php endif; ?>
	<?php if ($add_phone): ?>
	<a class="nav-link top-menu-tel" href="tel:<?= esc_attr($add_phone_link) ?>"><?= esc_html($add_phone) ?></a>
	<?php endif; ?>
	<?php if ($main_phone): ?>
	<a class="nav-link top-menu-tel" href="tel:<?= esc_attr($main_phone_link) ?>"><?= esc_html($main_phone) ?></a>
	<?php endif; ?>
	<?php if ($job_time): ?>
	<div class="mobile-bar-time d-flex align-items-center gap-2">
		<img src="<?= $img ?>ico-calendar.svg" class="mobile-menu-ico" alt="" />
		<?= $job_time_html ?>
	</div>
	<?php endif; ?>
</li>

<?php if ($whatsapp || $telegram || $max_link): ?>
<li class="nav-item d-flex d-xl-none gap-3">
	<?php if ($whatsapp): ?>
	<a class="ico-button" href="<?= esc_url($whatsapp) ?>" target="_blank">
		<img src="<?= $img ?>wa.png" class="d-block" width="40" height="40" alt="WhatsApp" />
	</a>
	<?php endif; ?>
	<?php if ($telegram): ?>
	<a class="ico-button" href="<?= esc_url($telegram) ?>" target="_blank">
		<img src="<?= $img ?>tg.png" class="d-block" width="40" height="40" alt="Telegram" />
	</a>
	<?php endif; ?>
	<?php if ($max_link): ?>
	<a class="ico-button" href="<?= esc_url($max_link) ?>" target="_blank">
		<img src="<?= $img ?>max.png" class="d-block" width="40" height="40" alt="Max" />
	</a>
	<?php endif; ?>
</li>
<?php endif; ?>

<li class="nav-item d-xl-none">
	<a class="btn btn-lg btn-corporate-color-1 w-100" href="#" data-bs-toggle="modal" data-bs-target="#callbackModal">Вызвать замерщика</a>
</li>

<?php
// items_wrap проходит через sprintf(), поэтому знаки % (например, в ссылках) экранируем
$mobile_menu = str_replace('%', '%%', ob_get_clean());


/*
 * ── $header_contacts ────────────────────────────────────────────────────────
 * Телефоны и мессенджеры справа от меню. Видны только на десктопе (xl+).
 * Выводятся в обоих хедерах.
 * ────────────────────────────────────────────────────────────────────────────
 */
ob_start(); ?>

<div class="header-contacts d-none d-xl-flex align-items-center gap-3 flex-shrink-0">
	<?php if ($add_phone): ?>
	<a class="top-menu-tel top-menu-tel-city" href="tel:<?= esc_attr($add_phone_link) ?>"><?= esc_html($add_phone) ?></a>
	<?php endif; ?>
	<?php if ($main_phone): ?>
	<a class="top-menu-tel" href="tel:<?= esc_attr($main_phone_link) ?>"><?= esc_html($main_phone) ?></a>
	<?php endif; ?>
	<div class="d-flex align-items-center top-bar-socials gap-2 flex-shrink-0">
		<?php if ($max_link): ?>
		<a class="ico-button flex-shrink-0" href="<?= esc_url($max_link) ?>" target="_blank">
			<img src="<?= $img ?>max.png" class="d-block flex-shrink-0" width="40" height="40" alt="Max" />
		</a>
		<?php endif; ?>
		<?php if ($telegram): ?>
		<a class="ico-button flex-shrink-0" href="<?= esc_url($telegram) ?>" target="_blank">
			<img src="<?= $img ?>tg.png" class="d-block flex-shrink-0" width="40" height="40" alt="Telegram" />
		</a>
		<?php endif; ?>
	</div>
</div>

<?php $header_contacts = ob_get_clean(); ?>

<!-- Статичный хедер поверх первого экрана (только xl+) -->
<header class="nd-header d-none d-xl-block">
	<!-- Верхняя информационная полоска: адрес, часы, обратный звонок -->
	<nav class="header-nav-top navbar navbar-expand-xl d-none d-xl-block py-0">
		<div class="container-fluid nd-px">
			<div class="collapse navbar-collapse">
				<ul class="navbar-nav align-items-center header-top-bar-nav w-100 py-2">
					<?php if ($address): ?>
					<li class="nav-item">
						<a class="nav-link">
							<div class="d-flex align-items-center gap-2">
								<img src="<?= $img ?>ico-pin-white.svg" alt="" class="mobile-ico" />
								<span class="address-footer"><?= esc_html($address) ?></span>
							</div>
						</a>
					</li>
					<?php endif; ?>
					<?php if ($job_time): ?>
					<li class="nav-item">
						<a class="nav-link">
							<div class="d-flex align-items-center gap-2">
								<img src="<?= $img ?>ico-clock-white.svg" alt="" class="mobile-ico" />
								<span class="time-footer"><?= $job_time_html ?></span>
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
	<!-- /Верхняя полоска -->

	<!-- Основная навигация: логотип + меню + контакты -->
	<nav class="header-nav-bottom navbar navbar-expand-xl py-0">
		<div class="container-fluid nd-px">
			<a class="navbar-brand" href="<?= home_url('/') ?>">
				<img src="<?= $img ?>logo-header.png" class="custom-logo d-block h-auto" width="220" height="69" alt="Логотип в шапке" decoding="async" />
			</a>

			<button class="p-0 border-0 navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#header-dark-nav" aria-controls="header-dark-nav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="header-dark-nav">
				<?php wp_nav_menu(array_merge($nav_menu_args, [
					'items_wrap' => '<ul id="%1$s" class="navbar-nav align-items-xl-center mx-auto mb-2 mb-xl-0 %2$s">%3$s</ul>',
				])); ?>
				<?= $header_contacts ?>
			</div>

		</div>
	</nav>
	<!-- /Основная навигация -->
</header>

<!-- Скользящий компактный хедер (на мобайле — основной) -->
<header id="sliding-header" class="shadow">
	<!-- Основная навигация: логотип + меню + контакты -->
	<nav class="header-nav-bottom navbar navbar-expand-xl navbar-light py-2 py-xl-1">
		<div class="container">
			<a class="navbar-brand" href="<?= home_url('/') ?>">
				<img src="<?= $img ?>logo-green.png" class="custom-logo d-block h-auto" width="160" height="49" alt="Логотип в шапке" decoding="async" />
			</a>

			<button class="p-0 border-0 navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#header-sliding-nav" aria-controls="header-sliding-nav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="header-sliding-nav">
				<?php wp_nav_menu(array_merge($nav_menu_args, [
					'items_wrap' => '<ul id="%1$s" class="navbar-nav align-items-xl-center mx-auto mb-2 mb-xl-0 %2$s">%3$s' . $mobile_menu . '</ul>',
				])); ?>
				<?= $header_contacts ?>
			</div>

		</div>
	</nav>
	<!-- /Основная навигация -->
</header>
