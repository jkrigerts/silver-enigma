# Atradumi

The lost and found list of a school. When something is found at school, the school clerk adds it here. Pupils and parents can then check whether their lost gloves or keys have turned up.

The app was built by a former pupil of the school. It is now maintained by the **Lāpītava** studio.

## What it does

- A list of found items with search, a category filter, sorting and pages
- A page for each item: title, description, category, where and when it was found, a picture
- Adding, editing and deleting items
- Light and dark mode, and a layout that works on phones

## Built with

Laravel 13 · PHP 8.5 · MySQL · Blade templates · plain CSS (no build step)

## Look

Calm and clean: a soft grey-green background, white cards with rounded corners, and one teal accent colour for buttons and links. The colours are defined once, at the top of `public/css/app.css`.

| Role | Light | Dark |
|---|---|---|
| Background | `#f4f6f5` | `#101514` |
| Cards | `#ffffff` | `#18201e` |
| Text | `#17211e` | `#e6eeeb` |
| Secondary text | `#5b6b66` | `#94a59f` |
| Lines | `#d5dedb` | `#2d3a36` |
| Accent (buttons, links) | `#0f766e` | `#4fd1c1` |
| Errors | `#b42318` | `#ff8f85` |

Text uses the system font of the device.
