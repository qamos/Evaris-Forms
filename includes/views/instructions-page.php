<?php
/**
 * Страница инструкций плагина
 *
 * @package Evaris_Forms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Определяем язык (по умолчанию русский)
$lang = isset( $_GET['lang'] ) && $_GET['lang'] === 'en' ? 'en' : 'ru';
?>

<div class="wrap evaris-forms-instructions">
	<h1>
		<span class="evaris-forms-logo">📚</span>
		<?php echo $lang === 'ru' ? 'Инструкция по использованию' : 'Usage Guide'; ?>
	</h1>

	<div class="evaris-forms-lang-switcher">
		<a href="<?php echo esc_url( add_query_arg( 'lang', 'ru', admin_url( 'admin.php?page=evaris-forms-instructions' ) ) ); ?>" class="button <?php echo $lang === 'ru' ? 'button-primary' : ''; ?>">
			Русский
		</a>
		<a href="<?php echo esc_url( add_query_arg( 'lang', 'en', admin_url( 'admin.php?page=evaris-forms-instructions' ) ) ); ?>" class="button <?php echo $lang === 'en' ? 'button-primary' : ''; ?>">
			English
		</a>
	</div>

	<div class="evaris-forms-instructions-content">
		<?php if ( $lang === 'ru' ) : ?>
			<!-- Русская версия -->
			<div class="evaris-forms-section">
				<h2>Быстрый старт</h2>
				
				<h3>Базовая форма</h3>
				<p>Добавьте простую контактную форму на любую страницу или запись:</p>
				<code>[evaris_contact_form]</code>
				<p>Эта форма включает поля: имя, email, телефон и сообщение.</p>

				<h3>Кастомная форма</h3>
				<p>Вы можете настроить поля формы, их обязательность и другие параметры:</p>
				<code>[evaris_form fields="name,email,message" required="email" title="Обратная связь"]</code>
			</div>

			<div class="evaris-forms-section">
				<h2>Параметры шорткода</h2>

				<h3><code>[evaris_form]</code> — основная форма</h3>
				<table class="widefat">
					<thead>
						<tr>
							<th>Параметр</th>
							<th>Описание</th>
							<th>По умолчанию</th>
							<th>Пример</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>fields</code></td>
							<td>Список полей через запятую</td>
							<td><code>name,email,phone,message</code></td>
							<td><code>fields="name,email,message"</code></td>
						</tr>
						<tr>
							<td><code>required</code></td>
							<td>Обязательные поля через запятую</td>
							<td><code>email</code></td>
							<td><code>required="name,email"</code></td>
						</tr>
						<tr>
							<td><code>title</code></td>
							<td>Заголовок формы</td>
							<td>—</td>
							<td><code>title="Свяжитесь с нами"</code></td>
						</tr>
						<tr>
							<td><code>button_text</code></td>
							<td>Текст кнопки отправки</td>
							<td><code>Отправить</code></td>
							<td><code>button_text="Отправить заявку"</code></td>
						</tr>
						<tr>
							<td><code>class</code></td>
							<td>Дополнительные CSS классы</td>
							<td>—</td>
							<td><code>class="evaris-form-dark"</code></td>
						</tr>
					</tbody>
				</table>

				<h3><code>[evaris_contact_form]</code> — готовая контактная форма</h3>
				<table class="widefat">
					<thead>
						<tr>
							<th>Параметр</th>
							<th>Описание</th>
							<th>По умолчанию</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>title</code></td>
							<td>Заголовок формы</td>
							<td><code>Contact us</code></td>
						</tr>
						<tr>
							<td><code>button_text</code></td>
							<td>Текст кнопки отправки</td>
							<td><code>Send message</code></td>
						</tr>
						<tr>
							<td><code>class</code></td>
							<td>Дополнительные CSS классы</td>
							<td>—</td>
						</tr>
					</tbody>
				</table>
			</div>

			<div class="evaris-forms-section">
				<h2>Доступные поля</h2>
				<p>Вы можете использовать следующие поля в параметре <code>fields</code>:</p>
				<ul>
					<li><strong><code>name</code></strong> — Имя</li>
					<li><strong><code>email</code></strong> — Email адрес</li>
					<li><strong><code>phone</code></strong> — Телефон</li>
					<li><strong><code>message</code></strong> — Сообщение (текстовое поле)</li>
					<li><strong><code>subject</code></strong> — Тема сообщения</li>
					<li><strong><code>company</code></strong> — Название компании</li>
				</ul>

				<h3>Примеры использования полей</h3>
				<p><strong>Только имя и email:</strong></p>
				<code>[evaris_form fields="name,email" required="name,email"]</code>

				<p><strong>Форма с темой:</strong></p>
				<code>[evaris_form fields="name,email,subject,message" required="name,email"]</code>

				<p><strong>Бизнес-форма с компанией:</strong></p>
				<code>[evaris_form fields="name,email,phone,company,message" required="name,email"]</code>
			</div>

			<div class="evaris-forms-section">
				<h2>Темы оформления</h2>
				<p>Плагин поддерживает несколько готовых тем оформления. Добавьте класс через параметр <code>class</code>:</p>

				<h3>Темная тема</h3>
				<code>[evaris_contact_form class="evaris-form-dark"]</code>

				<h3>Компактная форма</h3>
				<code>[evaris_contact_form class="evaris-form-compact"]</code>

				<h3>Горизонтальная форма</h3>
				<code>[evaris_contact_form class="evaris-form-inline"]</code>

				<h3>Комбинация тем</h3>
				<code>[evaris_contact_form class="evaris-form-dark evaris-form-compact"]</code>
			</div>

			<div class="evaris-forms-section">
				<h2>Настройка цвета</h2>
				<p>В настройках плагина (<strong>Evaris Forms → Settings → Design Settings</strong>) вы можете изменить основной цвет формы. По умолчанию используется оранжевый цвет <code>#e84c3d</code>, но вы можете выбрать любой цвет, который подходит вашему сайту.</p>
				<p>Цвет применяется к:</p>
				<ul>
					<li>Кнопке отправки</li>
					<li>Обязательным меткам (звездочкам)</li>
					<li>Фокусу на полях ввода</li>
					<li>Акцентам в админ-панели</li>
				</ul>
			</div>

			<div class="evaris-forms-section">
				<h2>Настройка Telegram</h2>
				<ol>
					<li>Откройте Telegram и найдите <a href="https://t.me/BotFather" target="_blank">@BotFather</a></li>
					<li>Отправьте команду <code>/newbot</code> и следуйте инструкциям</li>
					<li>Скопируйте токен бота (формат: <code>123456:ABC-DEF...</code>)</li>
					<li>Найдите <a href="https://t.me/userinfobot" target="_blank">@userinfobot</a> и отправьте <code>/start</code></li>
					<li>Скопируйте ваш Chat ID</li>
					<li>Перейдите в <strong>Evaris Forms → Settings</strong> в админке WordPress</li>
					<li>Вставьте токен и Chat ID в соответствующие поля</li>
					<li>Включите опцию "Enable Telegram"</li>
					<li>Нажмите "Send Test Message" для проверки подключения</li>
				</ol>
			</div>

			<div class="evaris-forms-section">
				<h2>Настройка Email</h2>
				<ol>
					<li>Перейдите в <strong>Evaris Forms → Settings</strong></li>
					<li>В разделе "Email Settings" укажите:
						<ul>
							<li>Email адрес для получения заявок</li>
							<li>Тему письма</li>
						</ul>
					</li>
					<li>Включите опцию "Enable Email"</li>
				</ol>
			</div>

			<div class="evaris-forms-section">
				<h2>Сохранение заявок</h2>
				<p>Все заявки автоматически сохраняются в базе данных WordPress. Вы можете просмотреть их в разделе <strong>Evaris Forms → Submissions</strong>.</p>
			</div>

			<div class="evaris-forms-section">
				<h2>Часто задаваемые вопросы</h2>
				
				<h3>Как убрать поле из формы?</h3>
				<p>Используйте параметр <code>fields</code> и укажите только нужные поля:</p>
				<code>[evaris_form fields="name,email,message"]</code>

				<h3>Как сделать поле обязательным?</h3>
				<p>Добавьте поле в параметр <code>required</code>:</p>
				<code>[evaris_form fields="name,email,phone" required="name,email"]</code>

				<h3>Как изменить текст кнопки?</h3>
				<p>Используйте параметр <code>button_text</code>:</p>
				<code>[evaris_form button_text="Отправить заявку"]</code>

				<h3>Форма не отправляется, что делать?</h3>
				<ol>
					<li>Проверьте настройки Telegram/Email в админке</li>
					<li>Убедитесь, что хотя бы один способ уведомлений включен</li>
					<li>Проверьте консоль браузера на наличие ошибок JavaScript</li>
				</ol>
			</div>

		<?php else : ?>
			<!-- English version -->
			<div class="evaris-forms-section">
				<h2>Quick Start</h2>
				
				<h3>Basic Form</h3>
				<p>Add a simple contact form to any page or post:</p>
				<code>[evaris_contact_form]</code>
				<p>This form includes: name, email, phone, and message fields.</p>

				<h3>Custom Form</h3>
				<p>You can customize form fields, required fields, and other parameters:</p>
				<code>[evaris_form fields="name,email,message" required="email" title="Contact Us"]</code>
			</div>

			<div class="evaris-forms-section">
				<h2>Shortcode Parameters</h2>

				<h3><code>[evaris_form]</code> — Main Form</h3>
				<table class="widefat">
					<thead>
						<tr>
							<th>Parameter</th>
							<th>Description</th>
							<th>Default</th>
							<th>Example</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>fields</code></td>
							<td>Comma-separated list of fields</td>
							<td><code>name,email,phone,message</code></td>
							<td><code>fields="name,email,message"</code></td>
						</tr>
						<tr>
							<td><code>required</code></td>
							<td>Comma-separated required fields</td>
							<td><code>email</code></td>
							<td><code>required="name,email"</code></td>
						</tr>
						<tr>
							<td><code>title</code></td>
							<td>Form title</td>
							<td>—</td>
							<td><code>title="Contact Us"</code></td>
						</tr>
						<tr>
							<td><code>button_text</code></td>
							<td>Submit button text</td>
							<td><code>Send</code></td>
							<td><code>button_text="Send Request"</code></td>
						</tr>
						<tr>
							<td><code>class</code></td>
							<td>Additional CSS classes</td>
							<td>—</td>
							<td><code>class="evaris-form-dark"</code></td>
						</tr>
					</tbody>
				</table>

				<h3><code>[evaris_contact_form]</code> — Ready Contact Form</h3>
				<table class="widefat">
					<thead>
						<tr>
							<th>Parameter</th>
							<th>Description</th>
							<th>Default</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><code>title</code></td>
							<td>Form title</td>
							<td><code>Contact us</code></td>
						</tr>
						<tr>
							<td><code>button_text</code></td>
							<td>Submit button text</td>
							<td><code>Send message</code></td>
						</tr>
						<tr>
							<td><code>class</code></td>
							<td>Additional CSS classes</td>
							<td>—</td>
						</tr>
					</tbody>
				</table>
			</div>

			<div class="evaris-forms-section">
				<h2>Available Fields</h2>
				<p>You can use the following fields in the <code>fields</code> parameter:</p>
				<ul>
					<li><strong><code>name</code></strong> — Name</li>
					<li><strong><code>email</code></strong> — Email address</li>
					<li><strong><code>phone</code></strong> — Phone number</li>
					<li><strong><code>message</code></strong> — Message (textarea)</li>
					<li><strong><code>subject</code></strong> — Subject line</li>
					<li><strong><code>company</code></strong> — Company name</li>
				</ul>

				<h3>Field Usage Examples</h3>
				<p><strong>Name and email only:</strong></p>
				<code>[evaris_form fields="name,email" required="name,email"]</code>

				<p><strong>Form with subject:</strong></p>
				<code>[evaris_form fields="name,email,subject,message" required="name,email"]</code>

				<p><strong>Business form with company:</strong></p>
				<code>[evaris_form fields="name,email,phone,company,message" required="name,email"]</code>
			</div>

			<div class="evaris-forms-section">
				<h2>Design Themes</h2>
				<p>The plugin supports several ready-made design themes. Add a class via the <code>class</code> parameter:</p>

				<h3>Dark Theme</h3>
				<code>[evaris_contact_form class="evaris-form-dark"]</code>

				<h3>Compact Form</h3>
				<code>[evaris_contact_form class="evaris-form-compact"]</code>

				<h3>Inline Form</h3>
				<code>[evaris_contact_form class="evaris-form-inline"]</code>

				<h3>Combined Themes</h3>
				<code>[evaris_contact_form class="evaris-form-dark evaris-form-compact"]</code>
			</div>

			<div class="evaris-forms-section">
				<h2>Color Customization</h2>
				<p>In the plugin settings (<strong>Evaris Forms → Settings → Design Settings</strong>), you can change the primary form color. By default, orange color <code>#e84c3d</code> is used, but you can choose any color that matches your website.</p>
				<p>The color is applied to:</p>
				<ul>
					<li>Submit button</li>
					<li>Required field markers (asterisks)</li>
					<li>Input field focus</li>
					<li>Admin panel accents</li>
				</ul>
			</div>

			<div class="evaris-forms-section">
				<h2>Telegram Setup</h2>
				<ol>
					<li>Open Telegram and find <a href="https://t.me/BotFather" target="_blank">@BotFather</a></li>
					<li>Send <code>/newbot</code> command and follow the instructions</li>
					<li>Copy the bot token (format: <code>123456:ABC-DEF...</code>)</li>
					<li>Find <a href="https://t.me/userinfobot" target="_blank">@userinfobot</a> and send <code>/start</code></li>
					<li>Copy your Chat ID</li>
					<li>Go to <strong>Evaris Forms → Settings</strong> in WordPress admin</li>
					<li>Paste the token and Chat ID in the corresponding fields</li>
					<li>Enable the "Enable Telegram" option</li>
					<li>Click "Send Test Message" to test the connection</li>
				</ol>
			</div>

			<div class="evaris-forms-section">
				<h2>Email Setup</h2>
				<ol>
					<li>Go to <strong>Evaris Forms → Settings</strong></li>
					<li>In the "Email Settings" section, specify:
						<ul>
							<li>Email address to receive submissions</li>
							<li>Email subject line</li>
						</ul>
					</li>
					<li>Enable the "Enable Email" option</li>
				</ol>
			</div>

			<div class="evaris-forms-section">
				<h2>Saving Submissions</h2>
				<p>All submissions are automatically saved to the WordPress database. You can view them in <strong>Evaris Forms → Submissions</strong>.</p>
			</div>

			<div class="evaris-forms-section">
				<h2>Frequently Asked Questions</h2>
				
				<h3>How to remove a field from the form?</h3>
				<p>Use the <code>fields</code> parameter and specify only the fields you need:</p>
				<code>[evaris_form fields="name,email,message"]</code>

				<h3>How to make a field required?</h3>
				<p>Add the field to the <code>required</code> parameter:</p>
				<code>[evaris_form fields="name,email,phone" required="name,email"]</code>

				<h3>How to change button text?</h3>
				<p>Use the <code>button_text</code> parameter:</p>
				<code>[evaris_form button_text="Send Request"]</code>

				<h3>Form is not submitting, what to do?</h3>
				<ol>
					<li>Check Telegram/Email settings in admin</li>
					<li>Make sure at least one notification method is enabled</li>
					<li>Check browser console for JavaScript errors</li>
				</ol>
			</div>
		<?php endif; ?>
	</div>
</div>

<style>
.evaris-forms-instructions {
	margin-top: 20px;
}
.evaris-forms-lang-switcher {
	margin: 20px 0;
}
.evaris-forms-lang-switcher .button {
	margin-right: 10px;
}
.evaris-forms-instructions-content {
	background: #fff;
	padding: 20px;
	border-radius: 8px;
	box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
	margin-top: 20px;
}
.evaris-forms-section {
	margin-bottom: 40px;
	padding-bottom: 30px;
	border-bottom: 1px solid #eee;
}
.evaris-forms-section:last-child {
	border-bottom: none;
}
.evaris-forms-section h2 {
	margin-top: 0;
	color: #23282d;
}
.evaris-forms-section h3 {
	margin-top: 25px;
	color: #23282d;
}
.evaris-forms-section code {
	background: #f5f5f5;
	padding: 2px 6px;
	border-radius: 3px;
	font-size: 0.9em;
}
.evaris-forms-section table {
	margin: 15px 0;
}
.evaris-forms-section ul,
.evaris-forms-section ol {
	margin: 15px 0;
	padding-left: 30px;
}
.evaris-forms-section li {
	margin: 8px 0;
}
</style>
