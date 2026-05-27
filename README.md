# Priti's Team Plugin

Reusable Elementor widget plugin by Priti Ghosh for modern team and post showcase sections.

## Features

- Elementor widget: **Priti's Team Showcase**
- Widget repeater controls for name, designation, department, bio, image, social links, experience, and button
- Optional `Team Member` custom post type with `Department` taxonomy
- Responsive grid controls
- Card alignment, height, image position, popup toggle, and search toggle
- Elementor style controls for background, border radius, typography, hover effect, and button colors
- AJAX department filtering with nonce verification
- Search filtering
- Popup modal with member details
- Lazy-loaded images
- Skeleton loading indicator
- Automatic **Load More** when more than 8 members exist
- Separate PHP, CSS, and JS files

## Installation

1. Copy the plugin folder into `wp-content/plugins/`.
2. Activate **Priti's Team Plugin** from WordPress admin.
3. Make sure Elementor is active.
4. Edit a page with Elementor and search for **Priti's Team Showcase**.

## Data Sources

The widget supports two data sources:

- **Widget Repeater:** Add team members directly inside Elementor.
- **Any Post Type:** Query Team Members, Posts, Pages, Products, or another public post type.

For the post type source:

- Use the post title as the member name.
- Use featured image as profile image.
- Choose the post type in the widget.
- Add a taxonomy slug for filters, such as `category`, `product_cat`, or `pp_team_department`.
- Optionally map ACF/meta fields for designation, experience, short bio, social links, button text, and button URL.
- If mapped fields are empty, the widget falls back to excerpt/content, permalink, and default labels where possible.
- In `Layout > Card Template`, choose **Elementor Loop Template** to render a saved Elementor Loop Item/template for each queried post instead of the built-in card templates.

## ACF Fields

When ACF Pro is active, the plugin registers a local field group for `Team Member` posts:

- `pp_designation`
- `pp_experience`
- `pp_short_bio`
- `pp_social_links` repeater
  - `platform`
  - `url`
  - `custom_icon`
- `pp_button_text`
- `pp_button_url`

Social links use Font Awesome platform icons by default. Uploading `custom_icon` overrides the default icon for that row. The profile image comes from the post featured image. The widget reads these ACF fields first, then falls back to legacy post meta and WordPress defaults.

## Customization

Use Elementor controls to change:

- Grid columns per device
- Card text alignment
- Card minimum height
- Image position
- Popup behavior
- Search visibility
- Card background
- Border and radius
- Name typography
- Hover style
- Button text/background colors

## Security Notes

- AJAX requests use `check_ajax_referer()`.
- User input is sanitized before use.
- Frontend output is escaped.
- AJAX supports logged-in and guest users.

## File Structure

```text
pritis-team-plugin/
├── assets/
│   ├── css/pp-team-showcase.css
│   └── js/pp-team-showcase.js
├── includes/
│   ├── ajax/class-pp-team-showcase-ajax.php
│   └── widgets/class-pp-team-showcase-widget.php
├── pritis-team-plugin.php
├── AI-USAGE-REPORT.md
└── README.md
```
