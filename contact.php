<?php

	/**
	 * Template Name: Контакты
	 * Template Post Type: page
	 *
	 * Перекрывает contact.php родительской темы: новый дизайн (header.php / footer-1.php этой темы).
	 * Все данные — из «Внешний вид → Настроить → Контакты»; пустые поля не выводятся.
	 */

	include __DIR__ . '/header.php';

	$img = get_stylesheet_directory_uri() . '/img/home';

	$socials = array_filter( array(
		array( mytheme_get_whatsapp(),  'wa.png',    'WhatsApp' ),
		array( mytheme_get_max(),       'max.png',   'Max' ),
		array( mytheme_get_telegram(),  'tg.png',    'Telegram' ),
		array( mytheme_get_instagram(), 'insta.png', 'Instagram' ),
		array( mytheme_get_vk(),        'vk.png',    'ВКонтакте' ),
	), function ( $s ) { return ! empty( $s[0] ); } );

?>

<!-- Home section -->
<section class="site-wrap">
	<div class="jobs-home-section home-bg-models" style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/hero.webp)"></div>

	<?php get_template_part( 'template-parts/header-section/header-section' ); ?>

	<div class="container">
		<div class="row align-items-center home-section-height min-home-section-height">
			<div class="col text-center">
				<h1 class="home-title"><?php the_title(); ?></h1>
			</div>
		</div>
	</div>
</section>
<!-- /Home section -->


<!-- Contacts -->
<section class="bg-white py-5">
	<div class="container">
		<div class="row g-4">

			<?php if ( mytheme_get_address_full() ) : ?>
			<div class="col-12 col-md-6 col-xl-3">
				<div class="d-flex align-items-start gap-2">
					<img src="<?php echo $img; ?>/ico-pin.svg" alt="" class="flex-shrink-0" width="20" height="22" />
					<span><?php echo wp_kses( mytheme_get_address_full(), array( 'br' => array() ) ); ?></span>
				</div>
			</div>
			<?php endif; ?>

			<?php if ( mytheme_get_job_time() ) : ?>
			<div class="col-12 col-md-6 col-xl-3">
				<div class="d-flex align-items-start gap-2">
					<img src="<?php echo $img; ?>/ico-calendar.svg" alt="" class="flex-shrink-0" width="20" height="22" />
					<span><?php echo wp_kses( mytheme_get_job_time(), array( 'br' => array() ) ); ?></span>
				</div>
			</div>
			<?php endif; ?>

			<?php if ( mytheme_get_phone() || mytheme_get_phone( 'additional' ) || mytheme_get_phones_extra() ) : ?>
			<div class="col-12 col-md-6 col-xl-3 d-flex flex-column gap-2">
				<?php if ( mytheme_get_phone() ) : ?>
				<a href="tel:<?php echo esc_attr( mytheme_get_phone_link() ); ?>" class="d-flex align-items-center gap-2 text-dark text-decoration-none">
					<img src="<?php echo $img; ?>/ico-phone.svg" alt="" class="flex-shrink-0" width="20" height="22" />
					<span><?php echo esc_html( mytheme_get_phone() ); ?></span>
				</a>
				<?php endif; ?>
				<?php if ( mytheme_get_phone( 'additional' ) ) : ?>
				<a href="tel:<?php echo esc_attr( mytheme_get_phone_link( 'additional' ) ); ?>" class="d-flex align-items-center gap-2 text-dark text-decoration-none">
					<img src="<?php echo $img; ?>/ico-phone.svg" alt="" class="flex-shrink-0" width="20" height="22" />
					<span><?php echo esc_html( mytheme_get_phone( 'additional' ) ); ?></span>
				</a>
				<?php endif; ?>
				<?php foreach ( mytheme_get_phones_extra() as $phone ) : ?>
				<a href="tel:<?php echo esc_attr( $phone['link'] ); ?>" class="d-flex align-items-center gap-2 text-dark text-decoration-none">
					<img src="<?php echo $img; ?>/ico-phone.svg" alt="" class="flex-shrink-0" width="20" height="22" />
					<span><?php echo esc_html( $phone['display'] ); ?></span>
				</a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>

			<?php if ( mytheme_get_email() || mytheme_get_emails_extra() ) : ?>
			<div class="col-12 col-md-6 col-xl-3 d-flex flex-column gap-2">
				<?php if ( mytheme_get_email() ) : ?>
				<a href="<?php echo esc_attr( mytheme_get_email_link() ); ?>" class="d-flex align-items-center gap-2 text-dark text-decoration-none">
					<img src="<?php echo $img; ?>/ico-mail.svg" alt="" class="flex-shrink-0" width="20" height="22" />
					<span><?php echo esc_html( mytheme_get_email() ); ?></span>
				</a>
				<?php endif; ?>
				<?php foreach ( mytheme_get_emails_extra() as $email_item ) : ?>
				<a href="mailto:<?php echo esc_attr( $email_item['email'] ); ?>" class="d-flex align-items-center gap-2 text-dark text-decoration-none">
					<img src="<?php echo $img; ?>/ico-mail.svg" alt="" class="flex-shrink-0" width="20" height="22" />
					<span><?php echo esc_html( $email_item['email'] ); ?></span>
				</a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>

		</div>

		<div class="d-flex flex-wrap align-items-center gap-3 mt-4">
			<button type="button" class="btn btn-lg btn-corporate-color-1" data-bs-toggle="modal" data-bs-target="#callbackModal">Обратный звонок</button>
			<?php if ( $socials ) : ?>
			<div class="d-flex align-items-center footer-socials">
				<?php foreach ( $socials as $s ) : ?>
				<a href="<?php echo esc_url( $s[0] ); ?>" target="_blank" class="social-links">
					<img class="d-block" src="<?php echo $img . '/' . $s[1]; ?>" alt="<?php echo esc_attr( $s[2] ); ?>" width="40" height="40" loading="lazy" />
				</a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</div>
	</div>
</section>
<!-- /Contacts -->


<?php if ( mytheme_get_address_full() ) : ?>
<!-- Карта: точка ставится по адресу из настроек -->
<section class="bg-white pb-5">
	<div class="container">
		<div id="map" style="height: 500px; border-radius: 10px; overflow: hidden;"></div>
	</div>
</section>

<script src="https://api-maps.yandex.ru/2.1/?apikey=67fa0c4f-ad3f-4f9e-bd3f-729ca47910bf&lang=ru_RU"></script>
<script>
	ymaps.ready(function () {
		var address = <?php echo wp_json_encode( wp_strip_all_tags( mytheme_get_address_full() ) ); ?>;
		ymaps.geocode(address, { results: 1 }).then(function (res) {
			var obj = res.geoObjects.get(0);
			if (!obj) { document.getElementById('map').style.display = 'none'; return; }
			var coords = obj.geometry.getCoordinates();
			var map = new ymaps.Map('map', { center: coords, zoom: 17 });
			map.geoObjects.add(new ymaps.Placemark(coords, { balloonContent: address }));
		});
	});
</script>
<?php endif; ?>


<?php include __DIR__ . '/footer-1.php'; ?>
