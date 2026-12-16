<?php

/**
 * Template: Квиз "Узнайте примерную стоимость вашей кухни" (новый дизайн)
 * Файл: template-parts/quiz/kitchen/quiz-kitchen.php
 * Описание: Квиз страницы Cucina. Вопрос «Какой предмет мебели» пропущен, ветка «кухня» задана в скрытом поле form-branch.
 *           Скрипт квиза: js/quiz.js (подключается в footer-1.php), письмо: template-parts/quiz/mails/quiz.php.
 *
 * Параметры:
 * $args['class'] - класс секции, по умолчанию 'quiz-section-new'
 *
 * Пример использования:
 * <?php get_template_part('template-parts/quiz/kitchen/quiz-kitchen'); ?>
 */
?>
<section id="quiz" class="quiz-section <?php echo esc_attr( $args['class'] ?? 'quiz-section-new' ); ?>">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col">
				<div class="section-title-wrapper text-center">
					<h2 class="section-title">Узнайте примерную стоимость вашей кухни</h2>
					<p class="section-subtitle">Ответьте на 8 коротких вопросов</p>
					<img
						class="text-center img-fluid"
						src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/section-title-dec.svg"
						style="margin-bottom: 60px"
					/>
				</div>

				<div class="quiz-question-container">
					<div class="row text-start quiz-question-wrapper">
						<div class="col" id="question-1" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>1/8</span> Какой предмет мебели Вас интересует?
							</h3>

							<div class="row quiz-questions-container">
								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-1-1">
										<input
											type="radio"
											id="answer-1-1"
											name="question-1"
											class="checkbox" checked
											value="Кухня"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/1-1.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Кухня</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-1-2">
										<input
											type="radio"
											id="answer-1-2"
											name="question-1"
											class="checkbox"
											value="Шкаф"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/1-2.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Шкаф</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-1-3">
										<input
											type="radio"
											id="answer-1-3"
											name="question-1"
											class="checkbox"
											value="Другой"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/1-3.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Другой</h6>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="0"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 0%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										disabled
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-1"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-2-kitchen">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>1/8</span> Форма (планировка) гарнитура?
							</h3>

							<div class="row quiz-questions-container">
								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-2-kitchen-1">
										<input
											type="radio"
											id="answer-2-kitchen-1"
											name="question-2-kitchen"
											class="checkbox"
											value="Прямая (линейная)"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/2-kitchen-1.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Прямая<br />(линейная)</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-2-kitchen-2">
										<input
											type="radio"
											id="answer-2-kitchen-2"
											name="question-2-kitchen"
											class="checkbox"
											value="Угловая (Г-образная)"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/2-kitchen-2.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Угловая<br />(Г-образная)</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-2-kitchen-3">
										<input
											type="radio"
											id="answer-2-kitchen-3"
											name="question-2-kitchen"
											class="checkbox"
											value="П-образная"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/2-kitchen-3.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">П-образная</h6>
								</div>
								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-2-kitchen-4">
										<input
											type="radio"
											id="answer-2-kitchen-4"
											name="question-2-kitchen"
											class="checkbox"
											value="С островом/барной стойкой"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/cucina/quiz-island.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">С островом/<br />барной стойкой</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-2-kitchen-5">
										<input
											type="radio"
											id="answer-2-kitchen-5"
											name="question-2-kitchen"
											class="checkbox"
											value="Ещё не определилась(ся), нужна консультация дизайнера"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/5-kitchen-4.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Еще не определилась(ся), нужна консультация дизайнера</h6>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="14"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 14%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
										disabled
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-2-kitchen"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-3-kitchen" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>2/8</span> Какие дополнительные особенности кухни Вы хотите?
							</h3>

							<div class="row quiz-questions-container">
								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-3-kitchen-1">
										<input
											type="checkbox"
											id="answer-3-kitchen-1"
											name="answer-3-kitchen-1"
											class="checkbox"
											value="Барная стойка"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/3-kitchen-1.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Барная стойка</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-3-kitchen-2">
										<input
											type="checkbox"
											id="answer-3-kitchen-2"
											name="answer-3-kitchen-2"
											class="checkbox"
											value="Островок"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/3-kitchen-2.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Островок</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-3-kitchen-3">
										<input
											type="checkbox"
											id="answer-3-kitchen-3"
											name="answer-3-kitchen-3"
											class="checkbox"
											value="Высота до потолка"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/3-kitchen-3.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Высота до потолка</h6>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="28"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 28%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-3-kitchen"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-4-kitchen" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>3/8</span> Введите размер кухни
							</h3>

							<div class="quiz-questions-container">
								<div class="row">
									<div class="col-12 mb-3">
										<label for="kitchen-size" class="mb-3"
											>Опишите своими словами размеры кухни, чтобы мы могли учесть
											все особенности и предложить точный расчет</label
										>
										<div>
											<textarea
												class="form-control"
												id="kitchen-size"
												name="kitchen-size"
												rows="8"
												placeholder="Например: 5 на 3 м или 3,3 м, барная стойка 1х1 м"
											></textarea>
										</div>
									</div>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="42"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 42%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-4-kitchen"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-5-kitchen" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>4/8</span> Какой стиль кухни Вы рассматриваете?
							</h3>

							<div class="row quiz-questions-container">
								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-5-kitchen-1">
										<input
											type="radio"
											id="answer-5-kitchen-1"
											name="question-5-kitchen"
											class="checkbox"
											value="Современный"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/5-kitchen-1.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Современный</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-5-kitchen-2">
										<input
											type="radio"
											id="answer-5-kitchen-2"
											name="question-5-kitchen"
											class="checkbox"
											value="Классический"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/5-kitchen-2.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Классический</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-5-kitchen-3">
										<input
											type="radio"
											id="answer-5-kitchen-3"
											name="question-5-kitchen"
											class="checkbox"
											value="Лофт"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/5-kitchen-3.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Лофт</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-5-kitchen-4">
										<input
											type="radio"
											id="answer-5-kitchen-4"
											name="question-5-kitchen"
											class="checkbox"
											value="Пока не знаю (нужна консультация)"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/5-kitchen-4.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">
										Пока не знаю (нужна консультация)
									</h6>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="56"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 56%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-5-kitchen"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-6-kitchen" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>5/8</span> Какой материал фасада Вы рассматриваете?
							</h3>

							<div class="row quiz-questions-container">
								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-6-kitchen-1">
										<input
											type="radio"
											id="answer-6-kitchen-1"
											name="question-6-kitchen"
											class="checkbox"
											value="ЛДСП"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/6-kitchen-1.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">ЛДСП</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-6-kitchen-2">
										<input
											type="radio"
											id="answer-6-kitchen-2"
											name="question-6-kitchen"
											class="checkbox"
											value="МДФ"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/6-kitchen-2.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">МДФ</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-6-kitchen-3">
										<input
											type="radio"
											id="answer-6-kitchen-3"
											name="question-6-kitchen"
											class="checkbox"
											value="Эмаль"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/6-kitchen-3.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Эмаль</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-6-kitchen-4">
										<input
											type="radio"
											id="answer-6-kitchen-4"
											name="question-6-kitchen"
											class="checkbox"
											value="Шпон"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/6-kitchen-4.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Шпон</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-6-kitchen-5">
										<input
											type="radio"
											id="answer-6-kitchen-5"
											name="question-6-kitchen"
											class="checkbox"
											value="Пластик"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/6-kitchen-5.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Пластик</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-6-kitchen-6">
										<input
											type="radio"
											id="answer-6-kitchen-6"
											name="question-6-kitchen"
											class="checkbox"
											value="AGT"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/6-kitchen-6.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">AGT</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-6-kitchen-7">
										<input
											type="radio"
											id="answer-6-kitchen-7"
											name="question-6-kitchen"
											class="checkbox"
											value="Массив"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/6-kitchen-7.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Массив</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-6-kitchen-8">
										<input
											type="radio"
											id="answer-6-kitchen-8"
											name="question-6-kitchen"
											class="checkbox"
											value="Пока не знаю (нужна консультация)"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/6-kitchen-8.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">
										Пока не знаю (нужна консультация)
									</h6>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="70"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 70%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-6-kitchen"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-6-5-kitchen" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>6/8</span> Какой бюджет Вы планируете?
							</h3>

							<div class="row quiz-questions-container d-flex flex-column">
								<div class="col-12 col-md-8">
									<label class="d-flex quiz-chek gap-3" for="answer-6-5-kitchen-1">
										<div class="option_item">
											<input
												type="radio"
												id="answer-6-5-kitchen-1"
												name="question-6-5-kitchen"
												class="checkbox"
												value="150 — 200 тыс. руб."
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">150 — 200 тыс. руб.</h6>
									</label>
								</div>

								<div class="col-12 col-md-8">
									<label class="d-flex quiz-chek gap-3" for="answer-6-5-kitchen-2">
										<div class="option_item">
											<input
												type="radio"
												id="answer-6-5-kitchen-2"
												name="question-6-5-kitchen"
												class="checkbox"
												value="200 — 300 тыс. руб."
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">200 — 300 тыс. руб.</h6>
									</label>
								</div>

								<div class="col-12 col-md-8">
									<label class="d-flex quiz-chek gap-3" for="answer-6-5-kitchen-3">
										<div class="option_item">
											<input
												type="radio"
												id="answer-6-5-kitchen-3"
												name="question-6-5-kitchen"
												class="checkbox"
												value="более 300 тыс. руб."
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">более 300 тыс. руб.</h6>
									</label>
								</div>

								<div class="col-12 col-md-8">
									<label class="d-flex quiz-chek gap-3" for="answer-6-5-kitchen-4">
										<div class="option_item">
											<input
												type="radio"
												id="answer-6-5-kitchen-4"
												name="question-6-5-kitchen"
												class="checkbox"
												value="не определился"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">не определился</h6>
									</label>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="84"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 84%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-6-5-kitchen"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-7-kitchen" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>7/8</span> Какой подарок Вы хотите получить в случае заказа?
							</h3>

							<div class="row quiz-questions-container">
								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-7-kitchen-1">
										<input
											type="radio"
											id="answer-7-kitchen-1"
											name="question-7-kitchen"
											class="checkbox"
											value="Дополнительная скидка 10%"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/7-kitchen-1.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Дополнительная скидка 10%</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-7-kitchen-2">
										<input
											type="radio"
											id="answer-7-kitchen-2"
											name="question-7-kitchen"
											class="checkbox"
											value="Беспроцентная рассрочка на 6 месяцев"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/7-kitchen-2.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">
										Беспроцентная рассрочка на 6 месяцев
									</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-7-kitchen-3">
										<input
											type="radio"
											id="answer-7-kitchen-3"
											name="question-7-kitchen"
											class="checkbox"
											value="Скидка 15% на заказ шкафа в течении года"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/7-kitchen-3.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">
										Скидка 15% на заказ шкафа в течении года
									</h6>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="84"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 96%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-7-kitchen"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-2-wardrobe" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>2/8</span> Какой тип шкафа Вам нужен?
							</h3>

							<div class="row quiz-questions-container">
								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-2-wardrobe-1">
										<input
											type="radio"
											id="answer-2-wardrobe-1"
											name="question-2-wardrobe"
											class="checkbox"
											value="Встроенный"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/2-wardrobe-1.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Встроенный</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-2-wardrobe-2">
										<input
											type="radio"
											id="answer-2-wardrobe-2"
											name="question-2-wardrobe"
											class="checkbox"
											value="Корпусный"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/2-wardrobe-2.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Корпусный</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-2-wardrobe-3">
										<input
											type="radio"
											id="answer-2-wardrobe-3"
											name="question-2-wardrobe"
											class="checkbox"
											value="Гардеробный"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/2-wardrobe-3.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Гардеробный</h6>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="14"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 14%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-2-wardrobe"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-3-wardrobe" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>3/8</span> Какого типа двери Вы хотите?
							</h3>

							<div class="row quiz-questions-container">
								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-3-wardrobe-1">
										<input
											type="radio"
											id="answer-3-wardrobe-1"
											name="question-3-wardrobe"
											class="checkbox"
											value="Купе"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/3-wardrobe-1.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Купе</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-3-wardrobe-2">
										<input
											type="radio"
											id="answer-3-wardrobe-2"
											name="question-3-wardrobe"
											class="checkbox"
											value="Распашные"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/3-wardrobe-2.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Распашные</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-3-wardrobe-3">
										<input
											type="radio"
											id="answer-3-wardrobe-3"
											name="question-3-wardrobe"
											class="checkbox"
											value="Радиусные"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/3-wardrobe-3.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Радиусные</h6>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="28"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 28%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-3-wardrobe"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-4-wardrobe" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>4/8</span> Какой материал фасада Вы хотите?
							</h3>

							<div class="row quiz-questions-container">
								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-4-wardrobe-1">
										<input
											type="radio"
											id="answer-4-wardrobe-1"
											name="question-4-wardrobe"
											class="checkbox"
											value="ЛДСП"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/4-wardrobe-1.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">ЛДСП</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-4-wardrobe-2">
										<input
											type="radio"
											id="answer-4-wardrobe-2"
											name="question-4-wardrobe"
											class="checkbox"
											value="Пескоструй"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/4-wardrobe-2.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Пескоструй</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-4-wardrobe-3">
										<input
											type="radio"
											id="answer-4-wardrobe-3"
											name="question-4-wardrobe"
											class="checkbox"
											value="Зеркало"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/4-wardrobe-3.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Зеркало</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-4-wardrobe-4">
										<input
											type="radio"
											id="answer-4-wardrobe-4"
											name="question-4-wardrobe"
											class="checkbox"
											value="Комбинированный"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/4-wardrobe-4.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Комбинированный</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-4-wardrobe-5">
										<input
											type="radio"
											id="answer-4-wardrobe-5"
											name="question-4-wardrobe"
											class="checkbox"
											value="Пока не знаю (нужна консультация)"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/4-wardrobe-5.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">
										Пока не знаю (нужна консультация)
									</h6>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="42"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 42%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-4-wardrobe"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-5-wardrobe" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>5/8</span> Какая ориентировочная ширина шкафа планируется?
							</h3>

							<div class="row quiz-questions-container">
								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-5-wardrobe-1">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-5-wardrobe-1"
												name="answer-5-wardrobe-1"
												class="checkbox"
												value="1м"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">1м</h6>
									</label>
								</div>

								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-5-wardrobe-2">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-5-wardrobe-2"
												name="answer-5-wardrobe-2"
												class="checkbox"
												value="1,5м"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">1,5м</h6>
									</label>
								</div>

								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-5-wardrobe-3">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-5-wardrobe-3"
												name="answer-5-wardrobe-3"
												class="checkbox"
												value="2м"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">2м</h6>
									</label>
								</div>

								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-5-wardrobe-4">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-5-wardrobe-4"
												name="answer-5-wardrobe-4"
												class="checkbox"
												value="2,5м"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">2,5м</h6>
									</label>
								</div>

								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-5-wardrobe-5">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-5-wardrobe-5"
												name="answer-5-wardrobe-5"
												class="checkbox"
												value="3м"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">3м</h6>
									</label>
								</div>

								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-5-wardrobe-6">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-5-wardrobe-6"
												name="answer-5-wardrobe-6"
												class="checkbox"
												value="3,5м"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">3,5м</h6>
									</label>
								</div>

								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-5-wardrobe-7">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-5-wardrobe-7"
												name="answer-5-wardrobe-7"
												class="checkbox"
												value="4м"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">4м</h6>
									</label>
								</div>

								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-5-wardrobe-8">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-5-wardrobe-8"
												name="answer-5-wardrobe-8"
												class="checkbox"
												value="4,5м"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">4,5м</h6>
									</label>
								</div>

								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-5-wardrobe-9">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-5-wardrobe-9"
												name="answer-5-wardrobe-9"
												class="checkbox"
												value="5м"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">5м</h6>
									</label>
								</div>

								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-5-wardrobe-10">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-5-wardrobe-10"
												name="answer-5-wardrobe-10"
												class="checkbox"
												value="Более 5 м"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">Более 5 м</h6>
									</label>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="56"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 56%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-5-wardrobe"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-6-wardrobe" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>6/8</span> Какое количество дверей Вы предполагаете?
							</h3>

							<div class="row quiz-questions-container">
								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-6-wardrobe-1">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-6-wardrobe-1"
												name="answer-6-wardrobe-1"
												class="checkbox"
												value="1"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">1</h6>
									</label>
								</div>

								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-6-wardrobe-2">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-6-wardrobe-2"
												name="answer-6-wardrobe-2"
												class="checkbox"
												value="2"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">2</h6>
									</label>
								</div>

								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-6-wardrobe-3">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-6-wardrobe-3"
												name="answer-6-wardrobe-3"
												class="checkbox"
												value="3"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">3</h6>
									</label>
								</div>

								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-6-wardrobe-4">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-6-wardrobe-4"
												name="answer-6-wardrobe-4"
												class="checkbox"
												value="4"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">4</h6>
									</label>
								</div>

								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-6-wardrobe-5">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-6-wardrobe-5"
												name="answer-6-wardrobe-5"
												class="checkbox"
												value="5"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">5</h6>
									</label>
								</div>

								<div class="col-12 col-md-8 col-lg-3">
									<label class="d-flex quiz-chek gap-3" for="answer-6-wardrobe-6">
										<div class="option_item">
											<input
												type="checkbox"
												id="answer-6-wardrobe-6"
												name="answer-6-wardrobe-6"
												class="checkbox"
												value="Более 5"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">Более 5</h6>
									</label>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="70"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 70%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-6-wardrobe"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-6-5-wardrobe" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>7/8</span> Какой бюджет Вы планируете?
							</h3>

							<div class="row quiz-questions-container d-flex flex-column">
								<div class="col-12 col-md-8">
									<label class="d-flex quiz-chek gap-3" for="answer-6-5-wardrobe-1">
										<div class="option_item">
											<input
												type="radio"
												id="answer-6-5-wardrobe-1"
												name="question-6-5-wardrobe"
												class="checkbox"
												value="75 — 100 тыс. руб."
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">75 — 100 тыс. руб.</h6>
									</label>
								</div>

								<div class="col-12 col-md-8">
									<label class="d-flex quiz-chek gap-3" for="answer-6-5-wardrobe-2">
										<div class="option_item">
											<input
												type="radio"
												id="answer-6-5-wardrobe-2"
												name="question-6-5-wardrobe"
												class="checkbox"
												value="100 — 150 тыс. руб."
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">100 — 150 тыс. руб.</h6>
									</label>
								</div>

								<div class="col-12 col-md-8">
									<label class="d-flex quiz-chek gap-3" for="answer-6-5-wardrobe-3">
										<div class="option_item">
											<input
												type="radio"
												id="answer-6-5-wardrobe-3"
												name="question-6-5-wardrobe"
												class="checkbox"
												value="более 150 тыс. руб."
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">более 150 тыс. руб.</h6>
									</label>
								</div>

								<div class="col-12 col-md-8">
									<label class="d-flex quiz-chek gap-3" for="answer-6-5-wardrobe-4">
										<div class="option_item">
											<input
												type="radio"
												id="answer-6-5-wardrobe-4"
												name="question-6-5-wardrobe"
												class="checkbox"
												value="не определился"
											/>
											<div class="option_inner text-start">
												<div class="shadow-wrapper-box"></div>
												<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
											</div>
										</div>
										<h6 class="quiz-section-h3 mb-4">не определился</h6>
									</label>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="84"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 84%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-6-5-wardrobe"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-7-wardrobe" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>8/8</span> Какой подарок Вы хотите получить в случае заказа?
							</h3>

							<div class="row quiz-questions-container">
								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-7-wardrobe-1">
										<input
											type="radio"
											id="answer-7-wardrobe-1"
											name="question-7-wardrobe"
											class="checkbox"
											value="Дополнительная скидка 10%"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/7-wardrobe-1.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">Дополнительная скидка 10%</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-7-wardrobe-2">
										<input
											type="radio"
											id="answer-7-wardrobe-2"
											name="question-7-wardrobe"
											class="checkbox"
											value="Беспроцентная рассрочка на 6 месяцев"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/7-wardrobe-2.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">
										Беспроцентная рассрочка на 6 месяцев
									</h6>
								</div>

								<div class="col-6 col-sm-4 col-xl-3">
									<label class="option_item mb-3" for="answer-7-wardrobe-3">
										<input
											type="radio"
											id="answer-7-wardrobe-3"
											name="question-7-wardrobe"
											class="checkbox"
											value="Скидка 15% на заказ шкафа в течение года"
										/>
										<div class="option_inner">
											<div class="shadow-wrapper">
												<div class="shadow-wrapper-decoration"></div>
											</div>
											<img
												loading="lazy"
												src="<?php echo get_stylesheet_directory_uri(); ?>/img/7-wardrobe-3.webp"
												style="width: 100%"
											/>
										</div>
									</label>
									<h6 class="quiz-section-h3 mb-4">
										Скидка 15% на заказ шкафа в течение года
									</h6>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="84"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 96%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-7-wardrobe"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-2-other" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>8/8</span> Для расчета опишите Ваше изделие
							</h3>

							<div class="row quiz-questions-container">
								<div class="col-12">
									<textarea
										type="text"
										rows="3"
										name="question-2-other-description"
										class="form-control"
										placeholder="Опишите изделие своими словами, укажите размеры, материалы и другую информацию"
									></textarea>
								</div>
							</div>

							<div class="row align-items-center">
								<div class="col-3 col-lg-1 mb-3 mb-lg-0">
									<div class="progress-title">Готово:</div>
								</div>

								<div class="col-9 col-lg-5 mb-3 mb-lg-0">
									<div
										class="progress"
										role="progressbar"
										aria-label="Progress"
										aria-valuenow="84"
										aria-valuemin="0"
										aria-valuemax="100"
									>
										<div class="progress-bar" style="width: 84%"></div>
									</div>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1">
									<input
										type="button"
										value="Назад"
										class="btn btn-corporate-color-outline-1"
									/>
								</div>

								<div class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2">
									<input
										type="button"
										id="btn-next-question-2-other"
										value="Далее"
										class="btn btn-corporate-color-1"
									/>
								</div>
							</div>
						</div>

						<div class="col" id="question-final" style="display: none">
							<h3 class="quiz-section-subtitle mb-4 text-start">
								<span>8/8</span> Куда отправить расчет
							</h3>

							<form
								action="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/mails/quiz.php"
								id="quiz"
								enctype="multipart/form-data"
								method="post"
								name="quiz"
								class="form"
							>
								<div class="loader-box"><span class="loader"></span></div>

								<input
									type="file"
									name="file[]"
									id="quiz-file-hidden"
									style="display: none"
									accept=".jpg,.jpeg,.png,.pdf,.heic"
								/>
								<input type="hidden" name="form-source" value="quiz" />
								<input type="hidden" name="button-context" value="quiz-configurator" />
								<input type="hidden" id="form-branch" name="form-branch" value="kitchen" />

								<div class="quiz-questions-container">
									<div class="row align-items-center">
										<div class="col-12 col-md-3 mb-3">
											<label class="option_item" for="answer-final-1">
												<div class="d-flex quiz-chek gap-2 align-items-center">
													<input
														type="checkbox"
														id="answer-final-1"
														name="answer-final-1"
														class="checkbox"
														value="Перезвонить"
														checked
													/>
													<div class="option_inner text-start">
														<div class="shadow-wrapper-box"></div>
														<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
													</div>
													<img
														src="<?php echo get_stylesheet_directory_uri(); ?>/img/messengers-icons.svg"
														class="qize-feedback-icons"
													/>
													<h6 class="quiz-section-h3 mb-0">Перезвонить</h6>
												</div>
											</label>
										</div>

										<div class="col-12 col-md-3 mb-3">
											<label class="option_item" for="answer-final-4">
												<div class="d-flex quiz-chek gap-2 align-items-center">
													<input
														type="checkbox"
														id="answer-final-4"
														name="answer-final-4"
														class="checkbox"
														value="Отправить в MAX"
													/>
													<div class="option_inner text-start">
														<div class="shadow-wrapper-box"></div>
														<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
													</div>
													<img
														src="<?php echo get_stylesheet_directory_uri(); ?>/img/home/max.png"
														class="qize-feedback-icons"
														width="40"
														height="40"
														alt="MAX"
													/>
													<h6 class="quiz-section-h3 mb-0">
														Max
													</h6>
												</div>
											</label>
										</div>

										<div class="col-12 col-md-3 mb-3">
											<label class="option_item" for="answer-final-3">
												<div class="d-flex quiz-chek gap-2 align-items-center">
													<input
														type="checkbox"
														id="answer-final-3"
														name="answer-final-3"
														class="checkbox"
														value="Отправить в Telegram"
													/>
													<div class="option_inner text-start">
														<div class="shadow-wrapper-box"></div>
														<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
													</div>
													<img
														src="<?php echo get_stylesheet_directory_uri(); ?>/img/telegram-icons.svg"
														class="qize-feedback-icons"
													/>
													<h6 class="quiz-section-h3 mb-0">
														Telegram
													</h6>
												</div>
											</label>
										</div>

										<div class="col-12 col-md-3 mb-3">
											<label class="option_item" for="answer-final-2">
												<div class="d-flex quiz-chek gap-2 align-items-center">
													<input
														type="checkbox"
														id="answer-final-2"
														name="answer-final-2"
														class="checkbox"
														value="Отправить в Whatsapp"
													/>
													<div class="option_inner text-start">
														<div class="shadow-wrapper-box"></div>
														<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/checkbox.svg" />
													</div>
													<img
														src="<?php echo get_stylesheet_directory_uri(); ?>/img/wa-icons.svg"
														class="qize-feedback-icons"
													/>
													<h6 class="quiz-section-h3 mb-0">
														Whatsapp
													</h6>
												</div>
											</label>
										</div>
									</div>

									<div class="row">
										<div class="col-12 col-md-6 col-xl-3 mt-md-4">
											<label for="feedback-phone" class="mb-1"
												>Номер телефона / ник в Telegram<span class="form__required">*</span></label
											>
											<div>
												<input
													type="text"
													class="form-control telMask"
													id="feedback-phone"
													name="form-phone"
													placeholder="+7 (___) ___-__-__"
													inputmode="text"
												/>
											</div>
										</div>

										<div class="col-12 col-md-6 col-md-5 mt-4">
											<label for="feedback-name" class="mb-1"
												>Как Вас зовут?<span class="form__required">*</span></label
											>
											<div>
												<input
													type="text"
													class="form-control"
													id="feedback-name"
													name="form-name"
													placeholder="Иванов Иван Иванович"
													required=""
												/>
											</div>
										</div>
									</div>
								</div>

								<div class="row mt-3">
									<div class="col-12">
										<div class="form-check form__privacy-policy-check">
											<label
												class="form-check-label"
												for="feedback-privacy-policy"
											>
												<input
													class="form-check-input"
													type="checkbox"
													value=""
													id="feedback-privacy-policy"
													required=""
												/>
												Я ознакомлен (-&nbsp;на) с <a href="#">политикой конфиденциальности</a>
												и даю согласие на обработку персональных данных
											</label>
										</div>
									</div>
								</div>

								<div class="row align-items-center mt-5 mt-xl-0">
									<div class="col-3 col-lg-1 mb-3 mb-lg-0">
										<div class="progress-title">Готово:</div>
									</div>

									<div class="col-9 col-lg-5 mb-3 mb-lg-0">
										<div
											class="progress"
											role="progressbar"
											aria-label="Progress"
											aria-valuenow="100"
											aria-valuemin="0"
											aria-valuemax="100"
										>
											<div class="progress-bar" style="width: 100%"></div>
										</div>
									</div>

									<div
										class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-2 order-sm-1"
									>
										<input
											type="button"
											value="Назад"
											class="btn btn-corporate-color-outline-1"
										/>
									</div>

									<div
										class="col-12 col-sm-6 col-lg-3 mb-3 mb-sm-0 order-1 order-sm-2"
									>
										<button type="submit" class="btn btn-corporate-color-1">
											Отправить
										</button>
									</div>
								</div>


								<input type="hidden" id="form-question-1" name="form-question-1" value="Кухня" />
								<input
									type="hidden"
									id="form-question-2-kitchen"
									name="form-question-2-kitchen"
								/>
								<input
									type="hidden"
									id="form-answer-3-kitchen-1"
									name="form-answer-3-kitchen-1"
								/>
								<input
									type="hidden"
									id="form-answer-3-kitchen-2"
									name="form-answer-3-kitchen-2"
								/>
								<input
									type="hidden"
									id="form-answer-3-kitchen-3"
									name="form-answer-3-kitchen-3"
								/>
								<input type="hidden" id="form-kitchen-size" name="form-kitchen-size" />

								<input
									type="hidden"
									id="form-question-5-kitchen"
									name="form-question-5-kitchen"
								/>
								<input
									type="hidden"
									id="form-question-6-kitchen"
									name="form-question-6-kitchen"
								/>
								<input
									type="hidden"
									id="form-question-7-kitchen"
									name="form-question-7-kitchen"
								/>
								<input
									type="hidden"
									id="form-question-2-wardrobe"
									name="form-question-2-wardrobe"
								/>
								<input
									type="hidden"
									id="form-question-3-wardrobe"
									name="form-question-3-wardrobe"
								/>
								<input
									type="hidden"
									id="form-question-4-wardrobe"
									name="form-question-4-wardrobe"
								/>
								<input
									type="hidden"
									id="form-answer-5-wardrobe-1"
									name="form-answer-5-wardrobe-1"
								/>
								<input
									type="hidden"
									id="form-answer-5-wardrobe-2"
									name="form-answer-5-wardrobe-2"
								/>
								<input
									type="hidden"
									id="form-answer-5-wardrobe-3"
									name="form-answer-5-wardrobe-3"
								/>
								<input
									type="hidden"
									id="form-answer-5-wardrobe-4"
									name="form-answer-5-wardrobe-4"
								/>
								<input
									type="hidden"
									id="form-answer-5-wardrobe-5"
									name="form-answer-5-wardrobe-5"
								/>
								<input
									type="hidden"
									id="form-answer-5-wardrobe-6"
									name="form-answer-5-wardrobe-6"
								/>
								<input
									type="hidden"
									id="form-question-6-5-kitchen"
									name="form-question-6-5-kitchen"
								/>
								<input
									type="hidden"
									id="form-answer-5-wardrobe-7"
									name="form-answer-5-wardrobe-7"
								/>
								<input
									type="hidden"
									id="form-answer-5-wardrobe-8"
									name="form-answer-5-wardrobe-8"
								/>
								<input
									type="hidden"
									id="form-answer-5-wardrobe-9"
									name="form-answer-5-wardrobe-9"
								/>
								<input
									type="hidden"
									id="form-answer-5-wardrobe-10"
									name="form-answer-5-wardrobe-10"
								/>
								<input
									type="hidden"
									id="form-answer-6-wardrobe-1"
									name="form-answer-6-wardrobe-1"
								/>
								<input
									type="hidden"
									id="form-answer-6-wardrobe-2"
									name="form-answer-6-wardrobe-2"
								/>
								<input
									type="hidden"
									id="form-answer-6-wardrobe-3"
									name="form-answer-6-wardrobe-3"
								/>
								<input
									type="hidden"
									id="form-answer-6-wardrobe-4"
									name="form-answer-6-wardrobe-4"
								/>
								<input
									type="hidden"
									id="form-answer-6-wardrobe-5"
									name="form-answer-6-wardrobe-5"
								/>
								<input
									type="hidden"
									id="form-answer-6-wardrobe-6"
									name="form-answer-6-wardrobe-6"
								/>
								<input
									type="hidden"
									id="form-question-6-5-wardrobe"
									name="form-question-6-5-wardrobe"
								/>
								<input
									type="hidden"
									id="form-question-7-wardrobe"
									name="form-question-7-wardrobe"
								/>
								<input
									type="hidden"
									id="form-question-2-other-description"
									name="form-question-2-other-description"
								/>
								<input
									type="hidden"
									id="form-answer-final-1"
									name="form-answer-final-1"
								/>
								<input
									type="hidden"
									id="form-answer-final-2"
									name="form-answer-final-2"
								/>
								<input
									type="hidden"
									id="form-answer-final-3"
									name="form-answer-final-3"
								/>
								<input
									type="hidden"
									id="form-answer-final-4"
									name="form-answer-final-4"
								/>
							</form>
						</div>

						<div class="col-xl-3">
							<div class="row justify-content-center">
								<div class="col pt-5 text-center text-xl-start">
									<div class="title">
										<h5 class="quiz-section-h3 quiz-section-h3-title">
											Нужна конcультация?
										</h5>
										<span class="quiz-section-h3-subtitle"
											>Отвечу на все вопросы!</span
										>
									</div>

									<div class="img-fluid mb-2 w-100 img-director mt-3">
										<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/img/director-img.jpg" />
									</div>

									<div class="job">
										<h5 class="quiz-section-h3 quiz-section-h3-title">Юлия</h5>
										<span class="quiz-section-h3-subtitle"
											>Управляющая магазином</span
										>
									</div>

									<div
										class="d-flex flex-column align-items-center align-items-xl-start"
									>
										<?php if ( mytheme_get_phone() ) : ?>
										<a href="tel:<?php echo esc_attr(mytheme_get_phone_link()); ?>" class="d-flex aling-items-center tel">
											<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/mobile-phone-ico.svg" />
											<span><?php echo esc_html(mytheme_get_phone()); ?></span>
										</a>
										<?php endif; ?>

										<div class="social">
											<?php if ( mytheme_get_telegram() ) : ?>
											<a href="<?php echo esc_url(mytheme_get_telegram()); ?>" target="_blank">
												<img
													src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/telegram-ico.svg"
													class="ico-button ps-0 pe-2"
												/>
											</a>
											<?php endif; ?>

											<?php if ( mytheme_get_whatsapp() ) : ?>
											<a
												href="<?php echo esc_url(mytheme_get_whatsapp()); ?>"
												target="_blank"
											>
												<img
													src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/whatsapp-ico.svg"
													class="ico-button pe-2"
												/>
											</a>
											<?php endif; ?>

											<?php if ( mytheme_get_max() ) : ?>
											<a
												href="<?php echo esc_url(mytheme_get_max()); ?>"
												target="_blank"
											>
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/max.svg" class="ico-button" />
											</a>
											<?php endif; ?>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
