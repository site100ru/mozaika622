<?php

/**
 * Template: Секция "Не определились с выбором? Поможем" (новый дизайн)
 * Файл: template-parts/order-section/order-section.php
 * Описание: Текст с преимуществами и форма заявки (имя, телефон, что интересует).
 *           Форма отправляется в mails/choice-mail.php
 *
 * Пример использования:
 * <?php get_template_part('template-parts/order-section/order-section'); ?>
 */
?>

<!-- Order section -->
<section class="order-section">
	<div class="container">
		<div class="row g-4 align-items-start">
			<div class="col-lg-5 d-flex flex-column gap-3 gap-lg-4 text-center text-lg-start">
				<h2>
					Не определились <br class="d-lg-none" />с&nbsp;выбором? <br class="d-lg-none" />Поможем
				</h2>
				<p class="section-description">
					Ответьте на несколько вопросов —<br />
					и мы подберём оптимальное решение<br />
					для вашего интерьера.
				</p>
				<ul class="order-list d-none d-lg-flex flex-column gap-1 list-unstyled lh-sm text-body-secondary">
					<li class="d-flex align-items-center gap-3 p-2">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-adv-1.svg" width="40" height="40" alt="" />
						<span>Бесплатная<br />консультация</span>
					</li>
					<li class="d-flex align-items-center gap-3 p-2">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-adv-2.svg" width="40" height="40" alt="" />
						<span>Дизайн проект<br />в&nbsp;подарок</span>
					</li>
					<li class="d-flex align-items-center gap-3 p-2">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/ico-adv-3.svg" width="40" height="40" alt="" />
						<span>Гарантия на<br />мебель 2 года</span>
					</li>
				</ul>
			</div>

			<div class="col-lg-7">
				<form method="post" action="<?php echo get_stylesheet_directory_uri(); ?>/mails/choice-mail.php" class="order-form p-3 p-lg-4 rounded-1 bg-white">
					<div class="row g-3">
						<div class="col-lg-6">
							<label class="form-label mb-1" for="order-name">Как вас зовут?*</label>
							<input type="text" name="name" id="order-name" class="form-control py-2" required />
						</div>
						<div class="col-lg-6">
							<label class="form-label mb-1" for="order-tel">Номер телефона*</label>
							<input type="text" name="tel" id="order-tel" class="form-control py-2 telMask" required />
						</div>
						<div class="col-lg-6">
							<label class="form-label mb-1" for="order-furniture">Что подбираете?*</label>
							<select name="furniture" id="order-furniture" class="form-select py-2" required>
								<option>Кухню</option>
								<option>Шкаф</option>
								<option>Гардеробную</option>
								<option>Прихожую</option>
								<option>Детскую</option>
								<option>Другое</option>
							</select>
						</div>
						<div class="col-lg-6 d-lg-none">
							<label class="form-label mb-1" for="order-need">Что нужно?</label>
							<select name="need" id="order-need" class="form-select py-2">
								<option>на заказ</option>
								<option>из наличия</option>
							</select>
						</div>
						<div class="col-12">
							<label class="form-label mb-1" for="order-comment">Комментарий (не обязательно)</label>
							<textarea name="comment" id="order-comment" class="form-control py-2" rows="2"></textarea>
						</div>
						<div class="col-12">
							<div class="form-check form__privacy-policy-check">
								<label class="form-check-label" for="order-privacy-policy">
									<input class="form-check-input" type="checkbox" value="" id="order-privacy-policy" checked="" required="" />
									Я ознакомлен (- на) с
									<a href="<?php echo home_url('/политика-конфиденциальности/'); ?>" target="_blank" class="text-success">политикой конфиденциальности</a>
									и даю согласие на обработку персональных данных
								</label>
							</div>
						</div>
						<div class="col-12 text-center">
							<input type="hidden" id="g-recaptcha-response-order-2" name="g-recaptcha-response" />
							<button type="submit" class="btn btn-lg btn-corporate-color-1 col-12 col-lg-auto">Отправить заявку</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>
<!-- /Order section -->
