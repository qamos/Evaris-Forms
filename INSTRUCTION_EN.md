# Evaris Forms Usage Guide

## Quick Start

### Basic Form

Add a simple contact form to any page or post:

```
[evaris_contact_form]
```

This form includes: name, email, phone, and message fields.

### Custom Form

You can customize form fields, required fields, and other parameters:

```
[evaris_form fields="name,email,message" required="email" title="Contact Us"]
```

## Shortcode Parameters

### `[evaris_form]` — Main Form

| Parameter | Description | Default | Example |
|-----------|-------------|---------|---------|
| `fields` | Comma-separated list of fields | `name,email,phone,message` | `fields="name,email,message"` |
| `required` | Comma-separated required fields | `email` | `required="name,email"` |
| `title` | Form title | — | `title="Contact Us"` |
| `button_text` | Submit button text | `Send` | `button_text="Send Request"` |
| `class` | Additional CSS classes | — | `class="evaris-form-dark"` |

### `[evaris_contact_form]` — Ready Contact Form

| Parameter | Description | Default | Example |
|-----------|-------------|---------|---------|
| `title` | Form title | `Contact us` | `title="Contact Us"` |
| `button_text` | Submit button text | `Send message` | `button_text="Send"` |
| `class` | Additional CSS classes | — | `class="evaris-form-compact"` |

## Available Fields

You can use the following fields in the `fields` parameter:

- **`name`** — Name
- **`email`** — Email address
- **`phone`** — Phone number
- **`message`** — Message (textarea)
- **`subject`** — Subject line
- **`company`** — Company name

### Field Usage Examples

**Name and email only:**
```
[evaris_form fields="name,email" required="name,email"]
```

**Form with subject:**
```
[evaris_form fields="name,email,subject,message" required="name,email"]
```

**Business form with company:**
```
[evaris_form fields="name,email,phone,company,message" required="name,email"]
```

## Design Themes

The plugin supports several ready-made design themes. Add a class via the `class` parameter:

### Dark Theme
```
[evaris_contact_form class="evaris-form-dark"]
```

### Compact Form
```
[evaris_contact_form class="evaris-form-compact"]
```

### Inline Form
```
[evaris_contact_form class="evaris-form-inline"]
```

### Combined Themes
```
[evaris_contact_form class="evaris-form-dark evaris-form-compact"]
```

## Color Customization

In the plugin settings (Evaris Forms → Settings → Design Settings), you can change the primary form color. By default, orange color `#e84c3d` is used, but you can choose any color that matches your website.

The color is applied to:
- Submit button
- Required field markers (asterisks)
- Input field focus
- Admin panel accents

## Telegram Setup

1. Open Telegram and find [@BotFather](https://t.me/BotFather)
2. Send `/newbot` command and follow the instructions
3. Copy the bot token (format: `123456:ABC-DEF...`)
4. Find [@userinfobot](https://t.me/userinfobot) and send `/start`
5. Copy your Chat ID
6. Go to **Evaris Forms → Settings** in WordPress admin
7. Paste the token and Chat ID in the corresponding fields
8. Enable the "Enable Telegram" option
9. Click "Send Test Message" to test the connection

## Email Setup

1. Go to **Evaris Forms → Settings**
2. In the "Email Settings" section, specify:
   - Email address to receive submissions
   - Email subject line
3. Enable the "Enable Email" option

## Saving Submissions

All submissions are automatically saved to the WordPress database. You can view them in **Evaris Forms → Submissions**.

## CSS Customization

You can add your own styles to your theme's `style.css` file:

```css
/* Change form width */
.evaris-form-wrapper {
    max-width: 800px;
}

/* Style fields */
.evaris-form input,
.evaris-form textarea {
    border-radius: 12px;
}

/* Style button */
.evaris-form-button {
    font-size: 1.1rem;
    padding: 1.2rem 2.5rem;
}
```

## Frequently Asked Questions

**How to remove a field from the form?**
Use the `fields` parameter and specify only the fields you need:
```
[evaris_form fields="name,email,message"]
```

**How to make a field required?**
Add the field to the `required` parameter:
```
[evaris_form fields="name,email,phone" required="name,email"]
```

**How to change button text?**
Use the `button_text` parameter:
```
[evaris_form button_text="Send Request"]
```

**Form is not submitting, what to do?**
1. Check Telegram/Email settings in admin
2. Make sure at least one notification method is enabled
3. Check browser console for JavaScript errors

## Support

If you have questions or issues:
- Website: [evaris.ru](https://evaris.ru/)
- Telegram: [@qamos](https://t.me/qamos)
- Email: hello@evaris.ru

---

Made with ❤️ by [Evaris Digital Agency](https://evaris.ru/)
