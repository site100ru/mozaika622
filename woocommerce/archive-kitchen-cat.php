<?php
	
	/**
	 * Каталог моделей (коллекций) кухонь.
	 * Подключается из woocommerce/taxonomy-product-cat.php для категории «Кухни», если у неё есть подкатегории.
	 *
	 * Карточки — подкатегории категории «Кухни»: название, описание и миниатюра берутся из админки
	 * (Товары → Категории). Если описание или миниатюра не заполнены — подставляются данные из массива
	 * $models_data по названию подкатегории. Подпись стиля (Эклектика, Неоклассика…) задаётся только в $models_data.
	 **/

	defined( 'ABSPATH' ) || exit;

	get_header();

	// Массив с данными моделей
	$models_data = array(
		'Feel glam' => array(
			'image_path'  => get_stylesheet_directory_uri() . '/img/cucina/model-feel-glam.webp',
			'style'       => 'Эклектика',
			'description' => 'Коллекция FEEL GLAM обладает уникальной душой, которую можно почувствовать, прикоснувшись к каждому ее элементу и проникнув в самую ее суть.<br />Образ, созданный изысканным очарованием, раскрывает свой характер при помощи особой геометрии.<br />Главная гламурная особенность этой коллекции скрыта не в цветах или материалах, не в металле или стекле, а в тонко продуманных линиях, формах и геометрии пространства.<br />Все гениальное просто: никакого смешения стилей, никакого излишества в дизайне, никаких сложных изваяний. Чувственные формы, текстуры которых раскрываются игрой света и тени.',
		),
		'Contempo' => array(
			'image_path'  => get_stylesheet_directory_uri() . '/img/cucina/model-contempo.webp',
			'style'       => 'Современный',
			'description' => 'CONTEMPO – это исключительная коллекция материалов преимущественно австрийского происхождения EGGER, сочетающая в себе комбинации разных поверхностей в ультрамодных цветах. Сочетание цветов, форм и поверхностей, которые не пытаются выделиться, а вместе образуют единое гармоничное целое.<br />С точки зрения цвета все новые декоры являются мягкими игроками, создающими общую атмосферу комнаты, а не акцентирующими внимание. В рамках этой переосмысленной структуры различные виды материалов можно комбинировать и использовать вне времени и трендов.<br />Харизматичный, вневременной и функциональный - CONTEMPO.',
		),
		'Neoclassic' => array(
			'image_path'  => get_stylesheet_directory_uri() . '/img/cucina/model-neoclassic.webp',
			'style'       => 'Неоклассика',
			'description' => 'Классические кухни в современном исполнении имеют особое звучание в интерьере – это симфония нежности и уюта. Когда классическая эстетика встречается с современной функциональностью, воплощается в жизнь коллекция кухонь NEOCLASSIC.<br />В наших проектах создается особая атмосфера роскоши, благодаря тонкой отделке рельефов фасадов и изысканным декоративным элементам.<br />Истинная неоклассика, вдохновленная величием прошлого, но обогащённая современными технологиями – пример изысканности и безупречного вкуса. Этот стиль подходит для тех, кто ценит прекрасное и стремится к совершенству.',
		),
		'Wood Inspiration' => array(
			'image_path'  => get_stylesheet_directory_uri() . '/img/cucina/model-wood-inspiration.webp',
			'style'       => 'Модерн',
			'description' => 'Новая коллекция фасадов из шпона рождена самой природой — её текстурой, теплотой, вневременной красотой.<br />Мы создавали её для тех, кто чувствует и ценит подлинность. Для тех, чьё сердце бьётся чаще от прикосновения к живому дереву, а взгляд ищет в рисунке волокон не просто узор, а историю. Сегодня, когда мир перенасыщен цифровыми текстурами, возвращение к природным истокам становится не просто трендом, а осознанной необходимостью.<br />Эта коллекция рождается на стыке глобального запроса на экологичность и личной потребности в тактильной, чувственной глубине.<br />Мы не создаем декор. Мы раскрываем характер, который уже заложен в дереве. Эта коллекция не оставит равнодушным. Она — для вдумчивого созерцания и тихого восхищения.',
		),
	);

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
				$model_data = isset( $models_data[ $model->name ] ) ? $models_data[ $model->name ] : array();

				// Миниатюра категории
				$thumbnail_id = get_term_meta( $model->term_id, 'thumbnail_id', true );
				if ( $thumbnail_id ) {
					$image_path = wp_get_attachment_image_url( $thumbnail_id, 'large' );
				} else {
					$image_path = isset( $model_data['image_path'] ) ? $model_data['image_path'] : wc_placeholder_img_src( 'large' );
				}

				// Описание категории
				$description = $model->description ? nl2br( $model->description ) : ( isset( $model_data['description'] ) ? $model_data['description'] : '' );
			?>
			<div class="col-lg-3">
				<div class="approximation project-container-2 model-card">
					<a href="<?php echo get_term_link( $model ); ?>">
						<img src="<?php echo esc_url( $image_path ); ?>" class="img-fluid" alt="Кухни Cucina <?php echo esc_attr( $model->name ); ?>" loading="lazy" />
						<div class="card-wrapper project-container-2-footer">
							<h3 class="model-card-title d-flex align-items-baseline text-nowrap m-0 fw-normal"><span class="model-card-name fw-medium text-uppercase"><?php echo esc_html( $model->name ); ?></span><?php if ( ! empty( $model_data['style'] ) ) : ?><span class="model-card-style fw-medium"><?php echo esc_html( $model_data['style'] ); ?></span><?php endif; ?></h3>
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
