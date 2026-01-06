# Инструкция по использованию Evaris Forms

## Быстрый старт

### Базовая форма

Добавьте простую контактную форму на любую страницу или запись:

```
[evaris_contact_form]
```

Эта форма включает поля: имя, email, телефон и сообщение.

### Кастомная форма

Вы можете настроить поля формы, их обязательность и другие параметры:

```
[evaris_form fields="name,email,message" required="email" title="Обратная связь"]
```

## Параметры шорткода

### `[evaris_form]` — основная форма

| Параметр | Описание | По умолчанию | Пример |
|----------|----------|--------------|--------|
| `fields` | Список полей через запятую | `name,email,phone,message` | `fields="name,email,message"` |
| `required` | Обязательные поля через запятую | `email` | `required="name,email"` |
| `title` | Заголовок формы | — | `title="Свяжитесь с нами"` |
| `button_text` | Текст кнопки отправки | `Отправить` | `button_text="Отправить заявку"` |
| `class` | Дополнительные CSS классы | — | `class="evaris-form-dark"` |

### `[evaris_contact_form]` — готовая контактная форма

| Параметр | Описание | По умолчанию | Пример |
|----------|----------|--------------|--------|
| `title` | Заголовок формы | `Contact us` | `title="Свяжитесь с нами"` |
| `button_text` | Текст кнопки отправки | `Send message` | `button_text="Отправить"` |
| `class` | Дополнительные CSS классы | — | `class="evaris-form-compact"` |

## Доступные поля

Вы можете использовать следующие поля в параметре `fields`:

- **`name`** — Имя
- **`email`** — Email адрес
- **`phone`** — Телефон
- **`message`** — Сообщение (текстовое поле)
- **`subject`** — Тема сообщения
- **`company`** — Название компании

### Примеры использования полей

**Только имя и email:**
```
[evaris_form fields="name,email" required="name,email"]
```

**Форма с темой:**
```
[evaris_form fields="name,email,subject,message" required="name,email"]
```

**Бизнес-форма с компанией:**
```
[evaris_form fields="name,email,phone,company,message" required="name,email"]
```

## Темы оформления

Плагин поддерживает несколько готовых тем оформления. Добавьте класс через параметр `class`:

### Темная тема
```
[evaris_contact_form class="evaris-form-dark"]
```

### Компактная форма
```
[evaris_contact_form class="evaris-form-compact"]
```

### Горизонтальная форма
```
[evaris_contact_form class="evaris-form-inline"]
```

### Комбинация тем
```
[evaris_contact_form class="evaris-form-dark evaris-form-compact"]
```

## Настройка цвета

В настройках плагина (Evaris Forms → Settings → Design Settings) вы можете изменить основной цвет формы. По умолчанию используется оранжевый цвет `#e84c3d`, но вы можете выбрать любой цвет, который подходит вашему сайту.

Цвет применяется к:
- Кнопке отправки
- Обязательным меткам (звездочкам)
- Фокусу на полях ввода
- Акцентам в админ-панели

## Настройка Telegram

1. Откройте Telegram и найдите [@BotFather](https://t.me/BotFather)
2. Отправьте команду `/newbot` и следуйте инструкциям
3. Скопируйте токен бота (формат: `123456:ABC-DEF...`)
4. Найдите [@userinfobot](https://t.me/userinfobot) и отправьте `/start`
5. Скопируйте ваш Chat ID
6. Перейдите в **Evaris Forms → Settings** в админке WordPress
7. Вставьте токен и Chat ID в соответствующие поля
8. Включите опцию "Enable Telegram"
9. Нажмите "Send Test Message" для проверки подключения

## Настройка Email

1. Перейдите в **Evaris Forms → Settings**
2. В разделе "Email Settings" укажите:
   - Email адрес для получения заявок
   - Тему письма
3. Включите опцию "Enable Email"

## Сохранение заявок

Все заявки автоматически сохраняются в базе данных WordPress. Вы можете просмотреть их в разделе **Evaris Forms → Submissions**.

## Кастомизация через CSS

Вы можете добавить свои стили в файл `style.css` вашей темы:

```css
/* Изменение размера формы */
.evaris-form-wrapper {
    max-width: 800px;
}

/* Стилизация полей */
.evaris-form input,
.evaris-form textarea {
    border-radius: 12px;
}

/* Стилизация кнопки */
.evaris-form-button {
    font-size: 1.1rem;
    padding: 1.2rem 2.5rem;
}
```

## Часто задаваемые вопросы

**Как убрать поле из формы?**
Используйте параметр `fields` и укажите только нужные поля:
```
[evaris_form fields="name,email,message"]
```

**Как сделать поле обязательным?**
Добавьте поле в параметр `required`:
```
[evaris_form fields="name,email,phone" required="name,email"]
```

**Как изменить текст кнопки?**
Используйте параметр `button_text`:
```
[evaris_form button_text="Отправить заявку"]
```

**Форма не отправляется, что делать?**
1. Проверьте настройки Telegram/Email в админке
2. Убедитесь, что хотя бы один способ уведомлений включен
3. Проверьте консоль браузера на наличие ошибок JavaScript

## Поддержка

Если у вас возникли вопросы или проблемы:
- Сайт: [evaris.ru](https://evaris.ru/)
- Telegram: [@qamos](https://t.me/qamos)
- Email: hello@evaris.ru

---

Сделано с ❤️ командой [Evaris Digital Agency](https://evaris.ru/)
