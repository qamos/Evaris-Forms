# Evaris Forms

**Простые формы с отправкой в Telegram и Email для WordPress**

Созданы командой [Evaris Digital Agency](https://evaris.ru/) для быстрого добавления контактных форм на сайт.

## 🚀 Особенности

- **Telegram уведомления** — мгновенные оповещения в ваш чат
- **Email уведомления** — дублирование на почту
- **Сохранение в БД** — все заявки хранятся в базе данных
- **Простые шорткоды** — легко добавить форму на любую страницу
- **Кастомизация** — настройте поля под свои нужды
- **Современный дизайн** — красивые формы из коробки
- **AJAX отправка** — без перезагрузки страницы

## 📦 Установка

1. Скачайте плагин
2. Загрузите в `/wp-content/plugins/`
3. Активируйте в админке WordPress
4. Перейдите в **Evaris Forms → Settings**

## 📚 Документация

- [Инструкция на русском языке](INSTRUCTION_RU.md)
- [Instruction in English](INSTRUCTION_EN.md)
- [Страница плагина](https://evaris.ru/products/evaris-forms/)

## ⚙️ Настройка Telegram

1. Откройте Telegram и найдите [@BotFather](https://t.me/BotFather)
2. Отправьте `/newbot` и следуйте инструкциям
3. Скопируйте токен бота
4. Найдите [@userinfobot](https://t.me/userinfobot) и отправьте `/start`
5. Скопируйте ваш Chat ID
6. Вставьте токен и Chat ID в настройки плагина
7. Нажмите "Send Test Message" для проверки

## 📝 Использование

### Базовая контактная форма

```
[evaris_contact_form]
```

### Кастомная форма

```
[evaris_form fields="name,email,phone,message" required="email" title="Обратная связь"]
```

### Параметры шорткода

| Параметр | Описание | По умолчанию |
|----------|----------|--------------|
| `fields` | Список полей через запятую | `name,email,phone,message` |
| `required` | Обязательные поля | `email` |
| `title` | Заголовок формы | — |
| `button_text` | Текст кнопки | `Send` |
| `class` | Дополнительные CSS классы | — |

### Доступные поля

- `name` — Имя
- `email` — Email
- `phone` — Телефон
- `message` — Сообщение
- `subject` — Тема
- `company` — Компания

## 🎨 Стилизация

### Настройка цвета

В настройках плагина (Evaris Forms → Settings → Design Settings) вы можете изменить основной цвет формы. По умолчанию используется оранжевый цвет `#e84c3d`, но вы можете выбрать любой цвет, который подходит вашему сайту.

Цвет применяется к:
- Кнопке отправки
- Обязательным меткам (звездочкам)
- Фокусу на полях ввода
- Акцентам в админ-панели

### CSS классы

```css
.evaris-form-wrapper { }        /* Обёртка формы */
.evaris-form { }                /* Сама форма */
.evaris-form-group { }          /* Группа поля */
.evaris-form-button { }         /* Кнопка отправки */
.evaris-form-message { }        /* Сообщение результата */
.evaris-form-message.success { } /* Успех */
.evaris-form-message.error { }   /* Ошибка */
```

### Готовые темы

Добавьте класс к шорткоду:

- `evaris-form-dark` — тёмная тема
- `evaris-form-compact` — компактный вид
- `evaris-form-inline` — горизонтальная форма

```
[evaris_contact_form class="evaris-form-dark"]
```

## 🔧 Хуки

### Фильтры

```php
// Изменить сообщение успеха
add_filter( 'evaris_forms_success_message', function( $message ) {
    return 'Ваша заявка принята!';
});

// Изменить данные перед отправкой
add_filter( 'evaris_forms_data', function( $data ) {
    $data['extra_data']['source'] = 'website';
    return $data;
});
```

### Действия

```php
// После успешной отправки
add_action( 'evaris_forms_submitted', function( $data, $submission_id ) {
    // Ваш код
}, 10, 2 );
```

## 📄 Лицензия

GNU General Public License v2 or later

## 🤝 Поддержка

- Сайт: [evaris.ru](https://evaris.ru/)
- Telegram: [@qamos](https://t.me/qamos)
- Email: hello@evaris.ru

## 💼 Нужна разработка?

Если вам нужен сайт на WordPress или Битрикс — [свяжитесь с нами](https://evaris.ru/kontakty/)!

---

Сделано с ❤️ командой [Evaris](https://evaris.ru/)
