# WPML ACF Translation Fix

**Contributors:** your-name
**Tags:** WPML, ACF, translation, fix, gallery, repeater
**Requires at least:** 5.0
**Tested up to:** 6.5
**Requires PHP:** 7.4
**Stable tag:** 1.0.0
**License:** GPLv2 or later
**License URI:** https://www.gnu.org/licenses/gpl-2.0.html
**Text Domain:** wpml-acf-translation-fix

---

## Description

WPML ACF Translation Fix is a lightweight WordPress plugin that fixes **missing ACF field keys** on **duplicated WPML translations** (post/page). It is particularly useful for ACF fields like **Gallery**, **Repeater**, and **Flexible Content**, which may break after duplicating a post for translation.

The plugin is safe for **large sites** because it fixes translations **one post at a time**, triggered manually by an admin, and provides a **WP-CLI interface** for power users.

### Features

- Fixes missing ACF field keys on WPML duplicated translations.
- Safe reload-based workflow (no AJAX, avoids broken page issues).
- Admin Bar button for one-click fixing on frontend.
- WP-CLI command to fix translations from the command line.
- Only fixes **missing fields**, does not overwrite existing data.
- Adds a **flag to mark posts as fixed**, avoiding repeated fixes.
- Fully **translatable** via WordPress gettext (`.pot`, `.po`, `.mo`).
- Logs fixes to debug.log when `WP_DEBUG` is enabled.
- Works with ACF **Gallery, Repeater, Flexible Content, and other custom fields**.

---

## Installation

1. Upload the `wpml-acf-translation-fix` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Make sure **ACF** and **WPML** are installed and active.
4. Make sure `WP_DEBUG` is enabled if you want to see log messages in `debug.log`.

---

## Usage

### Admin Bar Button (Frontend)

1. Open any **duplicated translation** of a post or page on the frontend.
2. If any ACF field keys are missing, you will see a **“Fix ACF Translation”** button in the admin bar.
3. Click the button: the page will reload and fix the broken fields automatically.
4. Once fixed, the plugin will mark the post as completed, and the button will no longer appear.

---

### WP-CLI Usage (Power Users)

The plugin provides a WP-CLI command to fix translations from the terminal.

#### Syntax

```bash
wp wpml-acf-fix <post_id>
````

#### Example

Fix translation for post ID 123:

```bash
wp wpml-acf-fix 123
```

**Output examples:**

* Post already fixed:

```
Success: Post already fixed.
```

* Fixed missing fields:

```
Success: Fixed 5 ACF fields on post 123.
```

**Notes:**

* Only works for **duplicated translations** created via WPML.
* Will not overwrite already existing field keys.
* Marks post as fixed to prevent repeated fixing.

---

### WPML & Translation Support

* All user-facing strings use WordPress i18n functions (`__()`) and the plugin text domain `wpml-acf-translation-fix`.
* Place translation files in `wpml-acf-translation-fix/languages/`.
* Works with **WPML String Translation**, **Loco Translate**, or standard `.po/.mo` files.

---

### Debug Logging

If `WP_DEBUG` is enabled in your `wp-config.php`, the plugin will log:

* Each field fixed.
* Total number of fields fixed per post.
* Post IDs and master post IDs.

Example log message:

```
[WPML ACF FIX] Fixed field 'gallery_images' on post 123 (master 101)
[WPML ACF FIX] Post 123 marked as fixed (5 fields)
```

---

## Frequently Asked Questions

**Q:** Will this overwrite any existing ACF values?
**A:** No. The plugin only adds missing `_field_name` meta with the correct field key. Existing field meta remains untouched.

**Q:** Can I bulk-fix all posts?
**A:** The plugin is designed for one-post-at-a-time fixes to prevent memory and timeout issues on large sites. You can use WP-CLI to loop over post IDs if necessary.

**Q:** What types of ACF fields are supported?
**A:** All ACF fields, including **Gallery, Repeater, Flexible Content**, and simple fields like text, select, image, etc.

---

## Changelog

### 1.0.0

* Initial release.
* Supports fixing missing ACF field keys on duplicated WPML translations.
* Admin Bar button for frontend fixes.
* Reload mode to safely fix broken pages.
* WP-CLI command for fixing translations.
* Debug logging and fixed-post flag.
* Fully translatable.

---

## License

GPLv2 or later — see [LICENSE](https://www.gnu.org/licenses/gpl-2.0.html).
