<?php
/**
 * Template: Секция "Частые вопросы" (новый дизайн)
 * Файл: template-parts/new-faq/new-faq.php
 * Описание: Аккордеон с частыми вопросами, выводится только на мобильных.
 *           Телефон и почта в ответах берутся из админки «Внешний вид → Настроить → Контакты»
 */
?>

<!-- FAQ section -->
<section class="advantages faq-section d-lg-none bg-body-tertiary">
	<div class="container">
		<div class="row">
			<div class="col text-center">
				<h2>Частые вопросы</h2>
				<p class="section-description">
					Здесь вы найдёте ответы на самые популярные вопросы наших пользователей. Мы собрали справочную информацию, разъяснили некоторые моменты.
				</p>
			</div>
		</div>
		<div class="accordion text-start mt-4" id="accordionExample">
			<div class="accordion-item p-2">
				<h3 class="accordion-header" id="heading-1">
					<button class="accordion-button collapsed position-relative pe-4 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="false" aria-controls="collapse-1">
						Сколько времени изготавливается кухня?
					</button>
				</h3>
				<div id="collapse-1" class="accordion-collapse collapse" aria-labelledby="heading-1" data-bs-parent="#accordionExample">
					<div class="accordion-body pt-3">
						<p class="text-body-secondary">Срок производства зависит от материалов и составляет от 20 рабочих дней. Сроки, в обязательном порядке, согласовываются с заказчиком при заключении договора.</p>
					</div>
				</div>
			</div>
			<div class="accordion-item p-2">
				<h3 class="accordion-header" id="heading-2">
					<button class="accordion-button position-relative pe-4 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="true" aria-controls="collapse-2">
						Как вызвать специалиста для проведения замера?
					</button>
				</h3>
				<div id="collapse-2" class="accordion-collapse collapse show" aria-labelledby="heading-2" data-bs-parent="#accordionExample">
					<div class="accordion-body pt-3">
						<p class="text-body-secondary">Вызвать замерщика Вы можете любым из способов: оставить онлайн-заявку на нашем сайте, написать на электронный адрес: <a href="<?php echo esc_attr(mytheme_get_email_link()); ?>" class="text-decoration-underline"><?php echo esc_html(mytheme_get_email()); ?></a>, позвонить по телефону <a href="tel:<?php echo esc_attr(mytheme_get_phone_link()); ?>" class="text-decoration-underline"><?php echo esc_html(mytheme_get_phone()); ?></a> или оставить заявку на обратный звонок, написать в Telegram или Whatsapp.</p>
					</div>
				</div>
			</div>
			<div class="accordion-item p-2">
				<h3 class="accordion-header" id="heading-3">
					<button class="accordion-button collapsed position-relative pe-4 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false" aria-controls="collapse-3">
						Сколько стоит вызов замерщика?
					</button>
				</h3>
				<div id="collapse-3" class="accordion-collapse collapse" aria-labelledby="heading-3" data-bs-parent="#accordionExample">
					<div class="accordion-body pt-3">
						<p class="text-body-secondary">Стоимость выезда замерщика составляет 1500 руб. Но если Вы заключаете договор, то замер для Вас обходится бесплатно, а оплаченный Вами выезд вычитается из суммы оплаты.</p>
					</div>
				</div>
			</div>
			<div class="accordion-item p-2">
				<h3 class="accordion-header" id="heading-4">
					<button class="accordion-button collapsed position-relative pe-4 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-4" aria-expanded="false" aria-controls="collapse-4">
						Если эскиз кухни уже есть, можно ли по нему получить расчет?
					</button>
				</h3>
				<div id="collapse-4" class="accordion-collapse collapse" aria-labelledby="heading-4" data-bs-parent="#accordionExample">
					<div class="accordion-body pt-3">
						<p class="text-body-secondary">Конечно! Направьте эскиз с Вашей кухней (или другой корпусной мебелью) на нашу электронную почту: <a href="<?php echo esc_attr(mytheme_get_email_link()); ?>" class="text-decoration-underline"><?php echo esc_html(mytheme_get_email()); ?></a>, дополнительно указав в письме материал фасадов, комплектацию, габариты мебели и мы предоставим расчет в ответном письме.</p>
					</div>
				</div>
			</div>
			<div class="accordion-item p-2">
				<h3 class="accordion-header" id="heading-5">
					<button class="accordion-button collapsed position-relative pe-4 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-5" aria-expanded="false" aria-controls="collapse-5">
						У вас цены ниже, чем обычно по городу. Почему?
					</button>
				</h3>
				<div id="collapse-5" class="accordion-collapse collapse" aria-labelledby="heading-5" data-bs-parent="#accordionExample">
					<div class="accordion-body pt-3">
						<p class="text-body-secondary">Наш салон является официальным представителем мебельной фабрики Cucina, которая выполняет заказы на всю страну и ближнее зарубежье, а следовательно имеет большие объемы закупки материалов и производства, что и удешевляет конечную стоимость продукции.</p>
					</div>
				</div>
			</div>
			<div class="accordion-item p-2">
				<h3 class="accordion-header" id="heading-6">
					<button class="accordion-button collapsed position-relative pe-4 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-6" aria-expanded="false" aria-controls="collapse-6">
						Какая модель кухни самая популярная?
					</button>
				</h3>
				<div id="collapse-6" class="accordion-collapse collapse" aria-labelledby="heading-6" data-bs-parent="#accordionExample">
					<div class="accordion-body pt-3">
						<p class="text-body-secondary">Предпочтения наших клиентов настолько разнообразны, что выделить какую-либо модель достаточно сложно. При разработке проекта мы учитываем все Ваши пожелания, а благодаря широчайшей коллекции фасадов и столешниц, могут быть сотни разных вариаций. В одном можем уверить Вас точно: какая бы ни была кухня от нашей фабрики по стилю или конфигурации, она идеально впишется в ваш интерьер и прослужит долгие годы.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- /FAQ section -->
