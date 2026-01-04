/**
 * Evaris Forms — Frontend JavaScript
 *
 * @package Evaris_Forms
 */

(function($) {
	'use strict';

	// Инициализация при загрузке DOM
	$(document).ready(function() {
		initForms();
	});

	/**
	 * Инициализация форм
	 */
	function initForms() {
		$('.evaris-form').on('submit', handleSubmit);
	}

	/**
	 * Обработка отправки формы
	 *
	 * @param {Event} e Событие submit
	 */
	function handleSubmit(e) {
		e.preventDefault();

		var $form = $(this);
		var $button = $form.find('.evaris-form-button');
		var $message = $form.find('.evaris-form-message');
		var formData = new FormData($form[0]);

		// Проверка на уже отправляющуюся форму
		if ($form.hasClass('loading')) {
			return;
		}

		// Добавляем action для AJAX
		formData.append('action', 'evaris_forms_submit');

		// Состояние загрузки
		$form.addClass('loading');
		$button.prop('disabled', true);
		$message.hide().removeClass('success error');

		// AJAX запрос
		$.ajax({
			url: evarisFormsAjax.ajaxurl,
			type: 'POST',
			data: formData,
			processData: false,
			contentType: false,
			success: function(response) {
				if (response.success) {
					showMessage($message, response.data.message, 'success');
					$form[0].reset();
				} else {
					showMessage($message, response.data.message, 'error');
				}
			},
			error: function() {
				showMessage($message, 'Connection error. Please try again.', 'error');
			},
			complete: function() {
				$form.removeClass('loading');
				$button.prop('disabled', false);
			}
		});
	}

	/**
	 * Показать сообщение
	 *
	 * @param {jQuery} $element Элемент сообщения
	 * @param {string} text     Текст сообщения
	 * @param {string} type     Тип (success/error)
	 */
	function showMessage($element, text, type) {
		$element
			.text(text)
			.removeClass('success error')
			.addClass(type)
			.fadeIn(300);

		// Скролл к сообщению
		$('html, body').animate({
			scrollTop: $element.offset().top - 100
		}, 300);

		// Автоскрытие success сообщения
		if (type === 'success') {
			setTimeout(function() {
				$element.fadeOut(300);
			}, 5000);
		}
	}

	/**
	 * Маска для телефона (опционально)
	 */
	function initPhoneMask() {
		var $phoneInputs = $('.evaris-form input[type="tel"]');
		
		$phoneInputs.on('input', function() {
			var value = $(this).val().replace(/\D/g, '');
			var formatted = '';
			
			if (value.length > 0) {
				if (value[0] === '7' || value[0] === '8') {
					formatted = '+7';
					if (value.length > 1) {
						formatted += ' (' + value.substring(1, 4);
					}
					if (value.length > 4) {
						formatted += ') ' + value.substring(4, 7);
					}
					if (value.length > 7) {
						formatted += '-' + value.substring(7, 9);
					}
					if (value.length > 9) {
						formatted += '-' + value.substring(9, 11);
					}
				} else {
					formatted = '+' + value;
				}
			}
			
			$(this).val(formatted);
		});
	}

})(jQuery);
